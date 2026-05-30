<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Hotel;
use App\Services\Analytics\AnalyticsReportService;
use App\Services\StripePricingService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(
        private AnalyticsReportService $reports,
        private StripePricingService $pricing,
    ) {
    }

    public function index()
    {
        $monthStart = now()->startOfMonth();
        $prevMonthStart = now()->subMonthNoOverflow()->startOfMonth();

        // ── CONVERSIONES (hoteles que se suscribieron POR PRIMERA VEZ este mes) ──
        $conversionsMonth = $this->countFirstSubscribersBetween($monthStart, now());
        $conversionsPrev = $this->countFirstSubscribersBetween($prevMonthStart, $monthStart);

        // ── CANCELACIONES (subs con canceled_at en el mes) ──
        $cancelationsMonth = \App\Models\Subscription::query()
            ->whereBetween('canceled_at', [$monthStart, now()])
            ->count();
        $cancelationsPrev = \App\Models\Subscription::query()
            ->whereBetween('canceled_at', [$prevMonthStart, $monthStart])
            ->count();

        // ── MRR actual y MRR aproximado a fin del mes anterior ──
        $mrr = $this->computeMrrNow();
        $mrrPrev = $this->computeMrrAt($monthStart);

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
            'conversions_month' => $conversionsMonth,
            'cancelations_month' => $cancelationsMonth,
            'mrr' => (int) round($mrr),
        ];

        // Variaciones vs mes anterior. invertColor=true en cancelaciones
        // (bajar cancelaciones es BUENO -> verde).
        $variations = [
            'mrr' => $this->variation($mrr, $mrrPrev),
            'conversions' => $this->variation($conversionsMonth, $conversionsPrev),
            'cancelations' => $this->variation($cancelationsMonth, $cancelationsPrev, invertColor: true),
        ];

        // Serie de los últimos 30 días (agregado de todos los hoteles) para el gráfico.
        $series = $this->reports->timeSeriesAllHotels(now()->subDays(29), now());

        $recent = AuditLog::query()
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'kpis' => $kpis,
            'variations' => $variations,
            'series' => $series,
            'recent' => $recent,
        ]);
    }

    /**
     * Hoteles que tienen su PRIMERA subscription (no cancelada) en el rango.
     * Es la definicion de "conversion del periodo".
     */
    private function countFirstSubscribersBetween(\Carbon\Carbon $from, \Carbon\Carbon $to): int
    {
        return DB::table('subscriptions as s1')
            ->whereBetween('s1.created_at', [$from, $to])
            ->whereNotIn('s1.estado', ['canceled'])
            ->whereNotExists(function ($q) use ($from) {
                $q->select(DB::raw(1))
                    ->from('subscriptions as s2')
                    ->whereColumn('s2.hotel_id', 's1.hotel_id')
                    ->where('s2.created_at', '<', $from)
                    ->whereNotIn('s2.estado', ['canceled']);
            })
            ->distinct('s1.hotel_id')
            ->count('s1.hotel_id');
    }

    /** MRR actual: suma del precio mensual de los hoteles pagadores ahora mismo. */
    private function computeMrrNow(): float
    {
        $hotels = Hotel::query()
            ->where('estado', 'activo')
            ->whereIn('plan_activo', ['basic', 'premium'])
            ->with('activeSubscription')
            ->get(['id', 'plan_activo']);

        return $hotels->sum(fn ($h) => $this->hotelMonthly($h, $h->activeSubscription?->plan_interval ?? 'monthly'));
    }

    /**
     * MRR aproximado a una fecha del pasado: hoteles cuya subscription EXISTIA
     * antes de esa fecha y NO estaba cancelada todavia. Aproximacion buena
     * para dashboard (no fiscal).
     */
    private function computeMrrAt(\Carbon\Carbon $at): float
    {
        $hotels = Hotel::query()
            ->whereIn('plan_activo', ['basic', 'premium'])
            ->whereHas('subscriptions', function ($q) use ($at) {
                $q->where('created_at', '<', $at)
                    ->where(function ($cq) use ($at) {
                        $cq->whereNull('canceled_at')
                            ->orWhere('canceled_at', '>=', $at);
                    });
            })
            ->with(['subscriptions' => function ($q) use ($at) {
                $q->where('created_at', '<', $at)
                    ->where(function ($cq) use ($at) {
                        $cq->whereNull('canceled_at')->orWhere('canceled_at', '>=', $at);
                    })
                    ->orderByDesc('id');
            }])
            ->get(['id', 'plan_activo']);

        return $hotels->sum(function ($h) {
            $interval = $h->subscriptions->first()?->plan_interval ?? 'monthly';
            return $this->hotelMonthly($h, $interval);
        });
    }

    /** Precio mensual del hotel segun su plan + intervalo. */
    private function hotelMonthly(Hotel $hotel, string $interval): float
    {
        $plan = $hotel->plan_activo;
        if ($interval === 'yearly') {
            return (float) ($this->pricing->monthlyEquivalent($plan)
                ?? (config('roomlyz.plans.'.$plan.'.price', 0) * 10 / 12));
        }
        return (float) ($this->pricing->amount($plan, 'monthly')
            ?? config('roomlyz.plans.'.$plan.'.price', 0));
    }

    /**
     * Devuelve la variacion entre $current y $previous con color asignado.
     * $invertColor=true (para cancelaciones): subir es ROJO, bajar es VERDE.
     */
    private function variation(float|int $current, float|int $previous, bool $invertColor = false): array
    {
        if ($previous == 0) {
            $pct = $current > 0 ? 100.0 : 0.0;
            $dir = $current > 0 ? 'up' : 'flat';
        } else {
            $diff = (($current - $previous) / $previous) * 100;
            $pct = round(abs($diff), 1);
            $dir = $diff > 0.1 ? 'up' : ($diff < -0.1 ? 'down' : 'flat');
        }

        $colorMap = $invertColor
            ? ['up' => '#d92d20', 'down' => '#2d6a3f', 'flat' => '#6b7785']
            : ['up' => '#2d6a3f', 'down' => '#d92d20', 'flat' => '#6b7785'];

        $signMap = ['up' => '+', 'down' => '-', 'flat' => ''];

        return [
            'pct' => $pct,
            'dir' => $dir,
            'sign' => $signMap[$dir],
            'color' => $colorMap[$dir],
            'has_data' => $previous > 0 || $current > 0,
        ];
    }
}
