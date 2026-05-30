<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Mail\SubscriptionCanceledMail;
use App\Models\Hotel;
use App\Models\Subscription;
use App\Models\User;
use App\Services\AuditService;
use App\Services\StripePricingService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    public function __construct(
        private StripeService $stripe,
        private StripePricingService $pricing,
    ) {
    }

    /**
     * El panel cliente vive en panel.roomlyz.com — el hotel se obtiene del
     * usuario logueado, NO del TenantMiddleware (que solo existe en hosts del hotel).
     */
    private function resolveHotel(Request $request): Hotel
    {
        $hotel = $request->attributes->get('hotel');
        if (! $hotel) {
            $user = $request->user('hotel');
            $hotel = $user?->hotel;
        }
        abort_if(! $hotel, 404);
        return $hotel;
    }

    public function index(Request $request)
    {
        $hotel = $this->resolveHotel($request);

        // Cogemos la subscription más reciente del hotel (descartamos solo canceladas).
        // Esto evita perder visibilidad si el estado de Stripe llega como
        // 'incomplete' o 'past_due'.
        $subscription = Subscription::query()
            ->where('hotel_id', $hotel->id)
            ->whereNotIn('estado', ['canceled'])
            ->latest('id')
            ->first();

        // Ultimas 3 facturas del hotel para preview rapido en la pagina.
        $invoices = \App\Models\Invoice::query()
            ->where('hotel_id', $hotel->id)
            ->orderByDesc('issued_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $planPricing = [
            'basic' => [
                'monthly' => $this->pricing->amount('basic', 'monthly') ?? 29,
                'yearly' => $this->pricing->amount('basic', 'yearly') ?? 290,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('basic') ?? 24.17,
                'savings' => $this->pricing->annualSavings('basic') ?? 58,
            ],
            'premium' => [
                'monthly' => $this->pricing->amount('premium', 'monthly') ?? 59,
                'yearly' => $this->pricing->amount('premium', 'yearly') ?? 590,
                'monthly_equivalent' => $this->pricing->monthlyEquivalent('premium') ?? 49.17,
                'savings' => $this->pricing->annualSavings('premium') ?? 118,
            ],
            'recovery' => [
                'one_time' => $this->pricing->amount('recovery', 'one_time') ?? 149,
            ],
        ];

        return view('hotel.billing.index', [
            'hotel' => $hotel,
            'subscription' => $subscription,
            'planPricing' => $planPricing,
            'invoices' => $invoices,
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', Rule::in(['basic', 'premium'])],
            'interval' => ['required', Rule::in(['monthly', 'yearly'])],
        ]);

        $hotel = $this->resolveHotel($request);

        $session = $this->stripe->createCheckoutSession(
            hotel: $hotel,
            plan: $data['plan'],
            interval: $data['interval'],
            successUrl: route('hotel.billing.index').'?checkout=success',
            cancelUrl: route('hotel.billing.index').'?checkout=cancel',
        );

        AuditService::log(
            accion: 'billing.checkout.created',
            hotelId: $hotel->id,
            datosNuevos: [
                'plan' => $data['plan'],
                'interval' => $data['interval'],
                'session_id' => $session->id,
            ],
        );

        return redirect()->away($session->url);
    }

    public function portal(Request $request)
    {
        $hotel = $this->resolveHotel($request);

        try {
            $session = $this->stripe->createBillingPortalSession(
                hotel: $hotel,
                returnUrl: route('hotel.billing.index'),
            );
        } catch (\Throwable $e) {
            // Errores tipicos: portal no activado en TEST, customer huerfano,
            // permiso revocado, etc. Logueamos el detalle completo en laravel.log
            // para diagnosticar.
            $msg = $e->getMessage();
            \Illuminate\Support\Facades\Log::error('Stripe Customer Portal error', [
                'hotel_id' => $hotel->id,
                'stripe_customer_id' => $hotel->stripe_customer_id,
                'class' => get_class($e),
                'error' => $msg,
            ]);

            $hint = '';
            if (stripos($msg, 'configuration') !== false) {
                $hint = ' Soporte: activa el Customer Portal en Stripe Dashboard → Settings → Billing → Customer portal y guarda los cambios.';
            } elseif (stripos($msg, 'no such customer') !== false) {
                $hint = ' Soporte: el customer ID de este hotel no existe en la cuenta Stripe actual (¿cambiaste de LIVE a TEST?).';
            } elseif (stripos($msg, 'customer_id') !== false || stripos($msg, 'customer') !== false) {
                $hint = ' Soporte: problema con el customer de Stripe asociado al hotel.';
            }

            AuditService::log('billing.portal.error', $hotel->id, datosNuevos: ['error' => $msg]);

            return back()->withErrors([
                'portal' => 'No se pudo abrir el portal de Stripe.'.$hint.' (Detalle: '.$msg.')',
            ]);
        }

        AuditService::log('billing.portal.opened', $hotel->id);
        return redirect()->away($session->url);
    }

    public function cancel(Request $request)
    {
        $hotel = $this->resolveHotel($request);
        $request->validate([
            'confirmation' => ['required', 'in:CANCELAR'],
        ], [
            'confirmation.in' => 'Para confirmar, escribe CANCELAR en mayúsculas.',
        ]);

        // Mismo criterio que en index(): ultima subscription no cancelada.
        // Asi cogemos tambien las que esten en 'incomplete' o con estado raro
        // mientras Stripe acaba de procesar.
        $subscription = Subscription::query()
            ->where('hotel_id', $hotel->id)
            ->whereNotIn('estado', ['canceled'])
            ->latest('id')
            ->first();

        if (! $subscription) {
            return back()->withErrors(['cancel' => 'No encontramos ninguna suscripción asociada a tu hotel.']);
        }
        if (! $subscription->stripe_subscription_id) {
            return back()->withErrors(['cancel' => 'Tu suscripción no tiene ID de Stripe registrado. Contacta con soporte.']);
        }

        try {
            $this->stripe->cancelAtPeriodEnd($subscription->stripe_subscription_id);
            $subscription->update(['canceled_at' => now()]);

            AuditService::log('billing.subscription.cancel_requested', $hotel->id);

            // Email de confirmacion al propietario en su idioma.
            $owner = User::where('hotel_id', $hotel->id)
                ->where('rol', 'hotel_owner')
                ->first(['email', 'idioma_panel']);
            $effectiveDate = $subscription->current_period_end?->format('d/m/Y') ?? '—';
            if ($owner?->email) {
                try {
                    Mail::to($owner->email)
                        ->locale($owner->idioma_panel ?? 'es')
                        ->send(new SubscriptionCanceledMail($hotel, $subscription, $effectiveDate));
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            $msg = 'Tu suscripción se cancelará al final del periodo actual';
            if ($subscription->current_period_end) {
                $msg .= ' ('.$subscription->current_period_end->format('d/m/Y').')';
            }
            $msg .= '. Mientras tanto tu web sigue activa.';

            return redirect()->route('hotel.billing.index')->with('flash_success', $msg);
        } catch (\Throwable $e) {
            return back()->withErrors(['cancel' => 'Error al cancelar: '.$e->getMessage()]);
        }
    }
}
