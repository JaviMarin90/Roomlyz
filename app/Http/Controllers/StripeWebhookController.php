<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Subscription;
use App\Services\AuditService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Event;

class StripeWebhookController extends Controller
{
    public function __construct(private StripeService $stripe)
    {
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

        Subscription::updateOrCreate(
            ['stripe_subscription_id' => $sub->id],
            [
                'hotel_id' => $hotel->id,
                'stripe_price_id' => $priceId,
                'plan' => $plan,
                'estado' => $sub->status,
                'trial_ends_at' => $sub->trial_end ? now()->createFromTimestamp($sub->trial_end) : null,
                'current_period_start' => $sub->current_period_start ? now()->createFromTimestamp($sub->current_period_start) : null,
                'current_period_end' => $sub->current_period_end ? now()->createFromTimestamp($sub->current_period_end) : null,
                'canceled_at' => $sub->canceled_at ? now()->createFromTimestamp($sub->canceled_at) : null,
            ]
        );

        // Si la subscripción está activa, marcamos el hotel como 'activo' con su plan
        if (in_array($sub->status, ['active', 'trialing'], true) && $plan) {
            $hotel->update([
                'estado' => 'activo',
                'plan_activo' => $plan,
            ]);
        }

        AuditService::log(
            accion: 'billing.subscription.upsert',
            hotelId: $hotel->id,
            datosNuevos: ['status' => $sub->status, 'plan' => $plan],
        );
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
        $hotel->update(['estado' => 'suspendido']);

        AuditService::log(
            accion: 'billing.subscription.canceled',
            hotelId: $hotel->id,
        );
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
        }
    }

    private function planFromPriceId(?string $priceId): ?string
    {
        if (! $priceId) {
            return null;
        }
        $prices = (array) config('services.stripe.prices', []);
        foreach ($prices as $plan => $configuredPrice) {
            if ($configuredPrice === $priceId) {
                return $plan;
            }
        }
        return null;
    }
}
