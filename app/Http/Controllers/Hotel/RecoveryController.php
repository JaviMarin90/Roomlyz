<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\StripeService;
use Illuminate\Http\Request;

/**
 * Oferta especial "Recuperar dominio" — pago único IVA incluido.
 * Precio configurado en roomlyz.recovery_plan.price.
 *
 * Solo accesible si el hotel tiene `recovery_offer_enabled = true`.
 * NO aparece en la pricing pública.
 */
class RecoveryController extends Controller
{
    public function __construct(private StripeService $stripe)
    {
    }

    public function show(Request $request)
    {
        $hotel = $request->attributes->get('hotel');

        if (! $hotel->recovery_offer_enabled) {
            abort(404);
        }

        return view('hotel.recovery.index', [
            'hotel' => $hotel,
            'price' => (int) config('roomlyz.recovery_plan.price'),
            'paid' => $hotel->recovery_offer_paid_at !== null,
        ]);
    }

    public function checkout(Request $request)
    {
        $hotel = $request->attributes->get('hotel');

        if (! $hotel->recovery_offer_enabled) {
            abort(404);
        }

        if ($hotel->recovery_offer_paid_at) {
            return back()->withErrors(['recovery' => 'Esta oferta ya está pagada.']);
        }

        // Checkout en modo 'payment' (pago único, no subscription)
        $session = $this->stripe->createRecoveryCheckoutSession(
            hotel: $hotel,
            successUrl: route('hotel.recovery.show').'?status=success',
            cancelUrl: route('hotel.recovery.show').'?status=cancel',
        );

        AuditService::log(
            accion: 'recovery.checkout.created',
            hotelId: $hotel->id,
            datosNuevos: ['session_id' => $session->id],
        );

        return redirect()->away($session->url);
    }
}
