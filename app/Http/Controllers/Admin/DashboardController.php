<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Hotel;
use App\Services\Analytics\AnalyticsReportService;
use App\Services\StripePricingService;

class DashboardController extends Controller
{
    public function __construct(
        private AnalyticsReportService $reports,
        private StripePricingService $pricing,
    ) {
    }

    public function index()
    {
        // Conversiones (clics a reservar) del mes en curso, sumando todos los hoteles.
        $totalsMonth = $this->reports->totalsGlobal(now()->startOfMonth(), now(), includeMarketing: false);

        // MRR (Monthly Recurring Revenue): ingreso recurrente normalizado a
        // /mes y SIEMPRE NETO (sin IVA — estandar SaaS, el IVA no es ingreso).
        // Fuente de verdad: hotel->plan_activo (no la fila de Subscription, que
        // puede llegar a estar incomplete o con plan=null si el webhook fallo).
        // Si el hotel tiene subscription con plan_interval=yearly, sumamos el
        // equivalente mensual (precio anual / 12).
        $payingHotels = Hotel::query()
            ->where('estado', 'activo')
            ->whereIn('plan_activo', ['basic', 'premium'])
            ->with('activeSubscription')
            ->get(['id', 'plan_activo']);

        $mrr = $payingHotels->sum(function ($hotel) {
            $plan = $hotel->plan_activo;
            $interval = $hotel->activeSubscription?->plan_interval ?? 'monthly';
            if ($interval === 'yearly') {
                // Equivalente mensual del precio anual (con descuento incluido).
                return (float) ($this->pricing->monthlyEquivalent($plan)
                    ?? (config('roomlyz.plans.'.$plan.'.price', 0) * 10 / 12));
            }
            return (float) ($this->pricing->amount($plan, 'monthly')
                ?? config('roomlyz.plans.'.$plan.'.price', 0));
        });

        $kpis = [
            'hotels_total' => Hotel::count(),
            'hotels_active' => Hotel::where('estado', 'activo')->count(),
            'hotels_demo' => Hotel::where('estado', 'demo')->count(),
            'demos_expiring' => Hotel::where('estado', 'demo')
                ->whereNotNull('demo_expires_at')
                ->whereBetween('demo_expires_at', [now(), now()->addDays(7)])
                ->count(),
            'hotels_basic' => Hotel::where('plan_activo', 'basic')->count(),
            'hotels_premium' => Hotel::where('plan_activo', 'premium')->count(),
            'domains_recovered' => Hotel::whereNotNull('recovery_offer_paid_at')->count(),
            'conversions_month' => $totalsMonth['booking_clicks'],
            'mrr' => (int) round($mrr),
        ];

        // Serie de los últimos 30 días (agregado de todos los hoteles) para el gráfico.
        $series = $this->reports->timeSeriesAllHotels(now()->subDays(29), now());

        $recent = AuditLog::query()
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'kpis' => $kpis,
            'series' => $series,
            'recent' => $recent,
        ]);
    }
}
