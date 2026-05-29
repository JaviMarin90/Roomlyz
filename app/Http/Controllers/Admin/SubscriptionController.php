<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\AuditService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function __construct(private StripeService $stripe)
    {
    }

    /**
     * Listado de suscripciones (todas las activas, trialing, past_due, canceladas...).
     * Stripe es la fuente de verdad: estos registros se sincronizan via webhook.
     */
    public function index(Request $request)
    {
        $estados = ['active', 'trialing', 'past_due', 'canceled', 'unpaid', 'incomplete'];

        $request->validate([
            'estado' => ['nullable', Rule::in($estados)],
            'plan' => ['nullable', Rule::in(['basic', 'premium'])],
            'q' => ['nullable', 'string', 'max:80'],
        ]);

        $query = Subscription::query()
            ->with(['hotel:id,uuid,nombre,dominio_custom,dominio_demo']);

        if ($estado = $request->input('estado')) {
            $query->where('estado', $estado);
        }
        if ($plan = $request->input('plan')) {
            $query->where('plan', $plan);
        }
        if ($q = $request->input('q')) {
            $query->whereHas('hotel', fn ($qh) => $qh->where('nombre', 'LIKE', '%'.$q.'%'));
        }

        $subs = $query->orderByDesc('current_period_end')->paginate(25)->withQueryString();

        // KPIs rapidos para la cabecera.
        $stats = [
            'active' => Subscription::where('estado', 'active')->count(),
            'trialing' => Subscription::where('estado', 'trialing')->count(),
            'past_due' => Subscription::where('estado', 'past_due')->count(),
            'mrr' => Subscription::whereIn('estado', ['active', 'trialing'])->get()
                ->sum(fn ($s) => (int) (config('roomlyz.plans.'.$s->plan.'.price') ?? 0)),
        ];

        return view('admin.subscriptions.index', [
            'subs' => $subs,
            'filters' => [
                'estado' => $request->input('estado'),
                'plan' => $request->input('plan'),
                'q' => $request->input('q'),
            ],
            'stats' => $stats,
            'estados' => $estados,
        ]);
    }

    /**
     * Cancela una suscripcion al final del periodo actual (no inmediato).
     * Stripe enviara customer.subscription.deleted cuando llegue la fecha.
     */
    public function cancel(Request $request, Subscription $subscription)
    {
        $request->validate(['confirmation' => ['required', 'in:CANCELAR']], [
            'confirmation.in' => 'Para confirmar la cancelación, escribe CANCELAR.',
        ]);

        if (! $subscription->stripe_subscription_id) {
            return back()->withErrors(['cancel' => 'La suscripción no tiene ID de Stripe.']);
        }

        try {
            $this->stripe->cancelAtPeriodEnd($subscription->stripe_subscription_id);
            $subscription->update(['canceled_at' => now()]);

            AuditService::log(
                accion: 'billing.subscription.canceled_by_admin',
                hotelId: $subscription->hotel_id,
                datosNuevos: ['subscription_id' => $subscription->stripe_subscription_id],
            );

            $msg = 'Cancelada al final del periodo';
            if ($subscription->current_period_end) {
                $msg .= ' ('.$subscription->current_period_end->format('d/m/Y').')';
            }

            return back()->with('flash_success', $msg.'.');
        } catch (\Throwable $e) {
            return back()->withErrors(['cancel' => 'Error de Stripe: '.$e->getMessage()]);
        }
    }

    /**
     * Revierte una cancelación pendiente (si todavia no se ejecuto).
     */
    public function reactivate(Subscription $subscription)
    {
        if (! $subscription->stripe_subscription_id) {
            return back()->withErrors(['reactivate' => 'La suscripción no tiene ID de Stripe.']);
        }

        try {
            $this->stripe->reactivateSubscription($subscription->stripe_subscription_id);
            $subscription->update(['canceled_at' => null]);

            AuditService::log(
                accion: 'billing.subscription.reactivated_by_admin',
                hotelId: $subscription->hotel_id,
            );

            return back()->with('flash_success', 'Suscripción reactivada.');
        } catch (\Throwable $e) {
            return back()->withErrors(['reactivate' => 'Error de Stripe: '.$e->getMessage()]);
        }
    }
}
