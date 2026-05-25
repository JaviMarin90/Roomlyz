<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\StripeService;
use Illuminate\Http\Request;

/**
 * Compra del dominio en propiedad.
 *
 * Roomlyz registró el dominio del hotel y lo mantiene a su nombre. Si el
 * propietario quiere ser dueño legal del dominio (poder llevárselo cuando
 * cancele suscripción), puede comprarlo con un pago único.
 */
class DomainPurchaseController extends Controller
{
    public function __construct(private StripeService $stripe)
    {
    }

    public function show(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $price = (int) config('roomlyz.recovery_plan.price', 39);
        return view('hotel.domain.show', [
            'hotel' => $hotel,
            'price' => $price,
            'alreadyPaid' => $hotel->domain_purchased_at !== null || $hotel->recovery_offer_paid_at !== null,
        ]);
    }

    public function checkout(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;

        if ($hotel->domain_purchased_at || $hotel->recovery_offer_paid_at) {
            return back()->withErrors(['domain' => 'El dominio ya está pagado.']);
        }

        $session = $this->stripe->createRecoveryCheckoutSession(
            hotel: $hotel,
            successUrl: route('hotel.domain.show').'?status=success',
            cancelUrl: route('hotel.domain.show').'?status=cancel',
        );

        AuditService::log('domain.checkout.created', $hotel->id, datosNuevos: ['session_id' => $session->id]);

        return redirect()->away($session->url);
    }
}
