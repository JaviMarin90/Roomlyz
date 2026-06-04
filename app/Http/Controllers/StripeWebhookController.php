<?php

namespace App\Http\Controllers;

use App\Mail\InvoicePaidMail;
use App\Mail\PaymentFailedMail;
use App\Models\Hotel;
use App\Models\Invoice;
use App\Models\Subscription;
use App\Models\User;
use App\Services\AdminNotificationService;
use App\Services\AuditService;
use App\Services\InvoiceService;
use App\Services\StripeService;
use App\Services\ViesService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Event;

class StripeWebhookController extends Controller
{
    public function __construct(
        private StripeService $stripe,
        private InvoiceService $invoices,
        private ViesService $vies,
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature', '');

        try {
            $event = $this->stripe->constructEvent($payload, $sigHeader);
        } catch (\UnexpectedValueException $e) {
            Log::warning('Stripe webhook: payload inválido', ['msg' => $e->getMessage()]);
            return response('Bad payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::warning('Stripe webhook: firma inválida', ['msg' => $e->getMessage()]);
            return response('Invalid signature', 401);
        }

        match ($event->type) {
            'checkout.session.completed' => $this->onCheckoutCompleted($event),
            'customer.subscription.created',
            'customer.subscription.updated' => $this->upsertSubscription($event),
            'customer.subscription.deleted' => $this->onSubscriptionDeleted($event),
            'invoice.payment_succeeded' => $this->onInvoicePaid($event),
            'invoice.payment_failed' => $this->onPaymentFailed($event),
            default => null, // ignoramos eventos no relevantes
        };

        return response('OK', 200);
    }

    private function onCheckoutCompleted(Event $event): void
    {
        $session = $event->data->object;
        $hotelId = (int) ($session->metadata->hotel_id ?? 0);

        $hotel = Hotel::find($hotelId);
        if (! $hotel) {
            Log::warning('Stripe webhook: hotel no encontrado en checkout', ['hotel_id' => $hotelId]);
            return;
        }

        $concept = $session->metadata->concept ?? null;

        // Antes de generar facturas, sincronizamos datos de facturación desde Stripe Customer
        $this->syncBillingFromStripe($hotel);

        // Pago único "Recuperar dominio" / "Comprar dominio" — mismo flujo, mismo precio.
        if ($concept === 'recovery' || $concept === 'domain_purchase') {
            $hotel->update([
                'recovery_offer_paid_at' => now(),
                'domain_purchased_at' => now(),
                'domain_purchase_stripe_session' => $session->id,
            ]);

            AuditService::log(
                accion: $concept === 'domain_purchase' ? 'domain.purchased' : 'recovery.paid',
                hotelId: $hotel->id,
                datosNuevos: ['session_id' => $session->id, 'amount' => $session->amount_total ?? null],
            );

            $invoice = $this->invoices->createFromPayment($hotel, [
                'amount_cents_total' => (int) ($session->amount_total ?? 0),
                'concept' => 'recovery',
                'plan' => null,
                'period_label' => 'Pago único · Compra de dominio',
                'stripe_payment_intent_id' => $session->payment_intent ?? null,
            ]);
            $this->sendInvoiceEmail($hotel, $invoice);
            return;
        }

        // Si la sesión es de subscription, las actualizaciones llegan por subscription.created/updated.
        AuditService::log(
            accion: 'billing.checkout.completed',
            hotelId: $hotel->id,
            datosNuevos: ['plan' => $session->metadata->plan ?? null],
        );
    }

    private function upsertSubscription(Event $event): void
    {
        $sub = $event->data->object;
        $hotelId = (int) ($sub->metadata->hotel_id ?? 0);

        $hotel = Hotel::find($hotelId);
        if (! $hotel) {
            Log::warning('Stripe webhook: subscription sin hotel_id válido', [
                'subscription_id' => $sub->id,
            ]);
            return;
        }

        $priceId = $sub->items->data[0]->price->id ?? null;
        $plan = $this->planFromPriceId($priceId) ?? ($sub->metadata->plan ?? null);
        $interval = $sub->metadata->interval ?? $this->intervalFromPriceId($priceId) ?? 'monthly';

        Subscription::updateOrCreate(
            ['stripe_subscription_id' => $sub->id],
            [
                'hotel_id' => $hotel->id,
                'stripe_price_id' => $priceId,
                'plan' => $plan,
                'plan_interval' => $interval,
                'estado' => $sub->status,
                'trial_ends_at' => $sub->trial_end ? now()->createFromTimestamp($sub->trial_end) : null,
                'current_period_start' => $sub->current_period_start ? now()->createFromTimestamp($sub->current_period_start) : null,
                'current_period_end' => $sub->current_period_end ? now()->createFromTimestamp($sub->current_period_end) : null,
                'canceled_at' => $sub->canceled_at ? now()->createFromTimestamp($sub->canceled_at) : null,
            ]
        );

        // Si la subscripción está activa, marcamos el hotel como 'activo' con su plan
        // y lo damos por CONTRATADO en el CRM de outreach (se pinta en verde).
        if (in_array($sub->status, ['active', 'trialing'], true) && $plan) {
            $hotel->update([
                'estado' => 'activo',
                'plan_activo' => $plan,
                'outreach_status' => 'cliente',
            ]);
        }

        AuditService::log(
            accion: 'billing.subscription.upsert',
            hotelId: $hotel->id,
            datosNuevos: ['status' => $sub->status, 'plan' => $plan],
        );

        // Notificación al admin solo en alta nueva (no en cada actualización).
        if ($event->type === 'customer.subscription.created'
            && in_array($sub->status, ['active', 'trialing'], true) && $plan) {
            AdminNotificationService::subscriptionCreated($hotel, $plan, $interval);
        }
    }

    private function onSubscriptionDeleted(Event $event): void
    {
        $sub = $event->data->object;
        $hotelId = (int) ($sub->metadata->hotel_id ?? 0);

        $hotel = Hotel::find($hotelId);
        if (! $hotel) {
            return;
        }

        Subscription::where('stripe_subscription_id', $sub->id)->update([
            'estado' => 'canceled',
            'canceled_at' => now(),
        ]);

        // El hotel pasa a suspendido al cancelar
        $planBefore = $hotel->plan_activo;
        $hotel->update(['estado' => 'suspendido']);

        AuditService::log(
            accion: 'billing.subscription.canceled',
            hotelId: $hotel->id,
        );

        AdminNotificationService::subscriptionCanceled($hotel, $planBefore);
    }

    /**
     * Cobro recurrente exitoso (mensualidad de suscripción).
     * Generamos factura propia con el desglose IVA correspondiente.
     */
    private function onInvoicePaid(Event $event): void
    {
        $stripeInvoice = $event->data->object;
        $customerId = $stripeInvoice->customer ?? null;
        $hotel = $customerId ? Hotel::where('stripe_customer_id', $customerId)->first() : null;

        if (! $hotel) {
            Log::warning('Stripe webhook invoice.payment_succeeded: hotel no encontrado', ['customer' => $customerId]);
            return;
        }

        // Sincronizar datos de facturación desde Stripe antes de generar la factura propia
        $this->syncBillingFromStripe($hotel);

        // Identifica el plan + intervalo a partir del price_id de la primera línea.
        $priceId = $stripeInvoice->lines->data[0]->price->id ?? null;
        $plan = $this->planFromPriceId($priceId);
        $interval = $this->intervalFromPriceId($priceId);

        $periodStart = $stripeInvoice->period_start ? now()->createFromTimestamp($stripeInvoice->period_start) : null;
        $periodEnd = $stripeInvoice->period_end ? now()->createFromTimestamp($stripeInvoice->period_end) : null;

        $invoice = $this->invoices->createFromPayment($hotel, [
            'amount_cents_total' => (int) ($stripeInvoice->amount_paid ?? $stripeInvoice->total ?? 0),
            'concept' => 'subscription',
            'plan' => $plan,
            'plan_interval' => $interval,
            'period_label' => $periodStart ? $periodStart->locale('es')->isoFormat('MMMM YYYY') : null,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'stripe_invoice_id' => $stripeInvoice->id,
            'stripe_payment_intent_id' => $stripeInvoice->payment_intent ?? null,
        ]);

        $this->sendInvoiceEmail($hotel, $invoice);

        // Notificación de renovación: solo en cobros de ciclo (no la primera factura).
        if (($stripeInvoice->billing_reason ?? null) === 'subscription_cycle') {
            $amount = number_format((int) ($stripeInvoice->amount_paid ?? 0) / 100, 2, ',', '.').' €';
            AdminNotificationService::subscriptionRenewed($hotel, $amount);
        }
    }

    /**
     * Envia la factura al propietario con el PDF adjunto.
     * Prioridad de destinatario: User propietario -> email_contacto del hotel.
     */
    private function sendInvoiceEmail(Hotel $hotel, ?Invoice $invoice): void
    {
        if (! $invoice) {
            return;
        }

        // Buscamos el owner para coger su email y su idioma de panel.
        $owner = User::where('hotel_id', $hotel->id)
            ->where('rol', 'hotel_owner')
            ->first(['email', 'idioma_panel']);

        $to = $owner?->email ?: $hotel->email_contacto;
        if (! $to) {
            return;
        }

        // Idioma del email: del owner > idioma_default del hotel > 'es'.
        $locale = $owner?->idioma_panel ?: ($hotel->idioma_default ?? 'es');

        try {
            Mail::to($to)->locale($locale)->send(new InvoicePaidMail($invoice));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar email de factura', [
                'invoice' => $invoice->number ?? null,
                'err' => $e->getMessage(),
            ]);
        }
    }

    private function onPaymentFailed(Event $event): void
    {
        $invoice = $event->data->object;
        $customerId = $invoice->customer ?? null;

        $hotel = $customerId ? Hotel::where('stripe_customer_id', $customerId)->first() : null;

        if ($hotel) {
            AuditService::log(
                accion: 'billing.payment.failed',
                hotelId: $hotel->id,
                datosNuevos: ['invoice_id' => $invoice->id, 'amount_due' => $invoice->amount_due],
            );

            // Aviso al propietario: actualiza metodo de pago antes de que suspendamos.
            $owner = User::where('hotel_id', $hotel->id)
                ->where('rol', 'hotel_owner')
                ->first(['email', 'idioma_panel']);
            $to = $owner?->email ?: $hotel->email_contacto;
            if ($to) {
                try {
                    Mail::to($to)
                        ->locale($owner?->idioma_panel ?: ($hotel->idioma_default ?? 'es'))
                        ->send(new PaymentFailedMail($hotel));
                } catch (\Throwable $e) {
                    Log::warning('No se pudo enviar email payment_failed', [
                        'hotel' => $hotel->id, 'err' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    /**
     * Trae el Customer de Stripe y actualiza Hotel.billing_* con sus datos.
     * Si el customer tiene un EU VAT, lo valida contra VIES.
     */
    private function syncBillingFromStripe(Hotel $hotel): void
    {
        if (! $hotel->stripe_customer_id) {
            return;
        }

        try {
            $customer = $this->stripe->client()->customers->retrieve(
                $hotel->stripe_customer_id,
                ['expand' => ['tax_ids']]
            );
        } catch (\Throwable $e) {
            Log::warning('No se pudo sincronizar customer Stripe', [
                'hotel' => $hotel->id, 'err' => $e->getMessage(),
            ]);
            return;
        }

        $update = [];

        if (! empty($customer->name)) {
            $update['billing_name'] = $customer->name;
        }

        $address = $customer->address ?? null;
        if ($address) {
            $line = trim(($address->line1 ?? '').' '.($address->line2 ?? ''));
            if ($line !== '') {
                $update['billing_address'] = $line;
            }
            if (! empty($address->city)) {
                $update['billing_city'] = $address->city;
            }
            if (! empty($address->postal_code)) {
                $update['billing_postal_code'] = $address->postal_code;
            }
            if (! empty($address->country)) {
                $update['billing_country'] = strtoupper($address->country);
            }
        }

        // Tax IDs: tomamos el primero de tipo eu_vat o similar
        $taxIds = $customer->tax_ids->data ?? [];
        foreach ($taxIds as $taxId) {
            $type = $taxId->type ?? null;
            $value = $taxId->value ?? null;
            if (! $value) {
                continue;
            }
            if (in_array($type, ['eu_vat', 'es_cif'], true)) {
                $update['billing_vat'] = $value;

                // Validamos contra VIES (solo si es eu_vat)
                if ($type === 'eu_vat') {
                    $vies = $this->vies->validate($value);
                    $update['billing_vat_vies_valid'] = $vies['valid'];
                    $update['billing_vat_checked_at'] = now();
                }
                break;
            }
        }

        if (! empty($update)) {
            $hotel->update($update);
        }
    }

    /**
     * Devuelve 'monthly' | 'yearly' según en qué slot esté configurado el price_id.
     */
    private function intervalFromPriceId(?string $priceId): ?string
    {
        if (! $priceId) {
            return null;
        }
        $prices = (array) config('services.stripe.prices', []);
        foreach ($prices as $plan => $value) {
            if (! is_array($value)) {
                continue;
            }
            foreach ($value as $interval => $configuredPrice) {
                if ($configuredPrice === $priceId) {
                    return $interval;
                }
            }
        }
        return null;
    }

    /**
     * Busca a qué plan ('basic' | 'premium' | 'recovery') corresponde un price_id de Stripe.
     * Recorre la estructura anidada (cada plan puede tener monthly/yearly).
     */
    private function planFromPriceId(?string $priceId): ?string
    {
        if (! $priceId) {
            return null;
        }
        $prices = (array) config('services.stripe.prices', []);
        foreach ($prices as $plan => $value) {
            if (is_array($value)) {
                foreach ($value as $configuredPrice) {
                    if ($configuredPrice === $priceId) {
                        return $plan;
                    }
                }
            } elseif ($value === $priceId) {
                return $plan;
            }
        }
        return null;
    }
}
