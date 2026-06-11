<?php

namespace App\Services;

use App\Models\Hotel;
use Stripe\BillingPortal\Session as PortalSession;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\Customer;
use Stripe\StripeClient;
use Stripe\Webhook;

/**
 * Wrapper sobre el SDK oficial de Stripe.
 *
 * Requiere:
 *   composer require stripe/stripe-php:^14.0
 *
 * Variables de entorno necesarias:
 *   STRIPE_SECRET=sk_live_...
 *   STRIPE_WEBHOOK_SECRET=whsec_...
 *   STRIPE_PRICE_BASIC_MONTHLY=price_...
 *   STRIPE_PRICE_BASIC_YEARLY=price_...
 *   STRIPE_PRICE_PREMIUM_MONTHLY=price_...
 *   STRIPE_PRICE_PREMIUM_YEARLY=price_...
 *   STRIPE_PRICE_RECOVERY=price_...
 */
class StripeService
{
    private StripeClient $client;

    public function __construct()
    {
        $secret = (string) config('services.stripe.secret');
        if ($secret === '') {
            throw new \RuntimeException('STRIPE_SECRET no está configurado.');
        }
        $this->client = new StripeClient([
            'api_key' => $secret,
            'stripe_version' => '2024-09-30.acacia',
        ]);
    }

    /**
     * Asegura que el hotel tiene un Customer de Stripe (lo crea si no).
     */
    public function ensureCustomer(Hotel $hotel): string
    {
        if ($hotel->stripe_customer_id) {
            return $hotel->stripe_customer_id;
        }

        $customer = $this->client->customers->create([
            'name' => $hotel->nombre,
            'email' => $hotel->email_contacto,
            'metadata' => [
                'hotel_id' => (string) $hotel->id,
                'hotel_uuid' => (string) $hotel->uuid,
                'hotel_slug' => (string) $hotel->slug,
            ],
        ]);

        $hotel->forceFill(['stripe_customer_id' => $customer->id])->save();

        return $customer->id;
    }

    /**
     * Crea una sesión de Checkout para suscribir al hotel a un plan + intervalo.
     *
     * $plan: 'basic' | 'premium'
     * $interval: 'monthly' | 'yearly'
     *
     * Activa Stripe Tax (calcula el IVA según país y tipo de cliente):
     *  - Particulares ES: 21%
     *  - Empresas UE con VAT VIES válido: 0% (inversión sujeto pasivo)
     *  - Fuera UE: 0%
     * Y pide opcionalmente el NIF/CIF (tax_id_collection).
     */
    public function createCheckoutSession(Hotel $hotel, string $plan, string $interval, string $successUrl, string $cancelUrl): CheckoutSession
    {
        $priceId = (string) config("services.stripe.prices.{$plan}.{$interval}", '');
        if ($priceId === '') {
            throw new \InvalidArgumentException("No hay price ID configurado para el plan {$plan} con intervalo {$interval}.");
        }

        $customerId = $this->ensureCustomer($hotel);

        return $this->client->checkout->sessions->create([
            'customer' => $customerId,
            'mode' => 'subscription',
            'line_items' => [[
                'price' => $priceId,
                'quantity' => 1,
            ]],
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'allow_promotion_codes' => true,
            'billing_address_collection' => 'required',
            'automatic_tax' => ['enabled' => true],
            'tax_id_collection' => ['enabled' => true],
            'customer_update' => [
                'address' => 'auto',
                'name' => 'auto',
            ],
            'metadata' => [
                'hotel_id' => (string) $hotel->id,
                'plan' => $plan,
                'interval' => $interval,
            ],
            'subscription_data' => [
                'metadata' => [
                    'hotel_id' => (string) $hotel->id,
                    'plan' => $plan,
                    'interval' => $interval,
                ],
            ],
        ]);
    }

    /**
     * Crea una sesión de Checkout para pago único de "Recuperar dominio".
     * Precio configurado en roomlyz.recovery_plan.price. mode=payment (no subscription).
     */
    public function createRecoveryCheckoutSession(Hotel $hotel, string $successUrl, string $cancelUrl): CheckoutSession
    {
        $priceId = (string) config('services.stripe.prices.recovery');
        if ($priceId === '') {
            throw new \InvalidArgumentException('STRIPE_PRICE_RECOVERY no está configurado.');
        }

        $customerId = $this->ensureCustomer($hotel);

        return $this->client->checkout->sessions->create([
            'customer' => $customerId,
            'mode' => 'payment',
            'line_items' => [[
                'price' => $priceId,
                'quantity' => 1,
            ]],
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'billing_address_collection' => 'required',
            'automatic_tax' => ['enabled' => true],
            'tax_id_collection' => ['enabled' => true],
            'customer_update' => [
                'address' => 'auto',
                'name' => 'auto',
            ],
            'metadata' => [
                'hotel_id' => (string) $hotel->id,
                'concept' => 'recovery',
            ],
        ]);
    }

    /**
     * Genera una URL del portal de facturación de Stripe (donde el cliente cambia tarjeta,
     * descarga facturas o cancela).
     */
    public function createBillingPortalSession(Hotel $hotel, string $returnUrl): PortalSession
    {
        if (! $hotel->stripe_customer_id) {
            throw new \RuntimeException('El hotel no tiene customer de Stripe (no ha completado nunca checkout).');
        }

        return $this->client->billingPortal->sessions->create([
            'customer' => $hotel->stripe_customer_id,
            'return_url' => $returnUrl,
        ]);
    }

    /**
     * Valida la firma del webhook y devuelve el evento.
     */
    public function constructEvent(string $payload, string $sigHeader): \Stripe\Event
    {
        $secret = (string) config('services.stripe.webhook.secret');
        $tolerance = (int) (config('services.stripe.webhook.tolerance') ?? 300);

        return Webhook::constructEvent($payload, $sigHeader, $secret, $tolerance);
    }

    public function client(): StripeClient
    {
        return $this->client;
    }

    /** Recupera una factura de Stripe por su id, o null si falla. */
    public function retrieveInvoice(string $invoiceId): ?\Stripe\Invoice
    {
        try {
            return $this->client->invoices->retrieve($invoiceId);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * IVA (en céntimos) que REALMENTE cobró Stripe en esa factura. 0 si no aplicó
     * impuesto (reverse charge, exportación…). Probamos varios campos por
     * robustez ante cambios de versión de la API.
     */
    public function taxCentsFromInvoice($stripeInvoice): int
    {
        if (isset($stripeInvoice->tax) && $stripeInvoice->tax !== null) {
            return (int) $stripeInvoice->tax;
        }
        $total = (int) ($stripeInvoice->amount_paid ?? $stripeInvoice->total ?? 0);
        if (isset($stripeInvoice->total_excluding_tax) && $stripeInvoice->total_excluding_tax !== null) {
            return max(0, $total - (int) $stripeInvoice->total_excluding_tax);
        }
        if (! empty($stripeInvoice->total_taxes)) {
            $sum = 0;
            foreach ($stripeInvoice->total_taxes as $t) {
                $sum += (int) ($t->amount ?? 0);
            }
            return $sum;
        }
        return 0;
    }

    /**
     * Cancela una suscripción al final del periodo de facturación.
     * El cliente conserva el servicio hasta esa fecha.
     */
    public function cancelAtPeriodEnd(string $subscriptionId): void
    {
        $this->client->subscriptions->update($subscriptionId, [
            'cancel_at_period_end' => true,
        ]);
    }

    /**
     * Reactiva una suscripción que está pendiente de cancelarse.
     */
    public function reactivateSubscription(string $subscriptionId): void
    {
        $this->client->subscriptions->update($subscriptionId, [
            'cancel_at_period_end' => false,
        ]);
    }
}
