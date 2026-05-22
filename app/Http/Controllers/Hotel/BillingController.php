<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\AuditService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    public function __construct(private StripeService $stripe)
    {
    }

    public function index(Request $request)
    {
        $hotel = $request->attributes->get('hotel');

        $subscription = Subscription::query()
            ->where('hotel_id', $hotel->id)
            ->whereIn('estado', ['active', 'trialing', 'past_due'])
            ->latest('current_period_start')
            ->first();

        return view('hotel.billing.index', [
            'hotel' => $hotel,
            'subscription' => $subscription,
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', Rule::in(['basic', 'standard'])],
        ]);

        $hotel = $request->attributes->get('hotel');

        $session = $this->stripe->createCheckoutSession(
            hotel: $hotel,
            plan: $data['plan'],
            successUrl: route('hotel.billing.index').'?checkout=success',
            cancelUrl: route('hotel.billing.index').'?checkout=cancel',
        );

        AuditService::log(
            accion: 'billing.checkout.created',
            hotelId: $hotel->id,
            datosNuevos: ['plan' => $data['plan'], 'session_id' => $session->id],
        );

        return redirect()->away($session->url);
    }

    public function portal(Request $request)
    {
        $hotel = $request->attributes->get('hotel');

        $session = $this->stripe->createBillingPortalSession(
            hotel: $hotel,
            returnUrl: route('hotel.billing.index'),
        );

        AuditService::log(
            accion: 'billing.portal.opened',
            hotelId: $hotel->id,
        );

        return redirect()->away($session->url);
    }
}
