<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Hotel;
use App\Models\Subscription;
use App\Services\Analytics\AnalyticsReportService;

class DashboardController extends Controller
{
    public function __construct(private AnalyticsReportService $reports)
    {
    }

    public function index()
    {
        // Conversiones (clics a reservar) del mes en curso, sumando todos los hoteles.
        $totalsMonth = $this->reports->totalsGlobal(now()->startOfMonth(), now(), includeMarketing: false);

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
            'mrr' => Subscription::whereIn('estado', ['active', 'trialing'])->get()->sum(function ($sub) {
                return (int) (config('roomlyz.plans.'.$sub->plan.'.price') ?? 0);
            }),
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
