<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Services\Analytics\AnalyticsReportService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsReportService $reports)
    {
    }

    /**
     * Dashboard global: agregados de TODOS los hoteles + ranking + marketing.
     */
    public function index(Request $request)
    {
        [$start, $end, $range] = $this->resolveRange($request);
        [$prevStart, $prevEnd] = $this->reports->previousPeriod($start, $end);

        // Totales agregados (suma de todos los hoteles, sin marketing)
        $totalsHotels = $this->reports->totalsGlobal($start, $end, includeMarketing: false);
        $totalsHotelsPrev = $this->reports->totalsGlobal($prevStart, $prevEnd, includeMarketing: false);

        // Totales de la web de marketing roomlyz.com
        $totalsMarketing = $this->reports->totals(null, $start, $end);

        $data = [
            'range' => $range,
            'start' => $start,
            'end' => $end,
            'totalsHotels' => $totalsHotels,
            'varPageviews' => $this->reports->variation($totalsHotels['pageviews'], $totalsHotelsPrev['pageviews']),
            'varUniques' => $this->reports->variation($totalsHotels['uniques'], $totalsHotelsPrev['uniques']),
            'varBooking' => $this->reports->variation($totalsHotels['booking_clicks'], $totalsHotelsPrev['booking_clicks']),
            'totalsMarketing' => $totalsMarketing,
            'seriesMarketing' => $this->reports->timeSeries(null, $start, $end),
            'seriesHotels' => $this->reports->timeSeriesAllHotels($start, $end),
            'ranking' => $this->reports->hotelsRanking($start, $end, 20),
            'topCountries' => $this->reports->topCountries(null, $start, $end, 10),
        ];

        // Si la petición pide partial (AJAX desde el range selector), devolvemos solo el body
        if ($this->isInlineRequest($request)) {
            return view('admin.analytics.partials.index-body', $data);
        }

        return view('admin.analytics.index', $data);
    }

    /**
     * Detalle por hotel (drill-down desde el ranking).
     */
    public function showHotel(Request $request, Hotel $hotel)
    {
        [$start, $end, $range] = $this->resolveRange($request);
        [$prevStart, $prevEnd] = $this->reports->previousPeriod($start, $end);

        $totals = $this->reports->totals($hotel->id, $start, $end);
        $totalsPrev = $this->reports->totals($hotel->id, $prevStart, $prevEnd);

        $pv = $totals['pageviews'];
        $bc = $totals['booking_clicks'];
        $conversion = $pv > 0 ? round(($bc / $pv) * 100, 2) : 0;

        $data = [
            'hotel' => $hotel,
            // Métricas reducidas (visitas, únicas, clics en reservar), igual que el cliente.
            'clientView' => true,
            'range' => $range,
            'start' => $start,
            'end' => $end,
            'totals' => $totals,
            'conversion' => $conversion,
            'varPageviews' => $this->reports->variation($totals['pageviews'], $totalsPrev['pageviews']),
            'varUniques' => $this->reports->variation($totals['uniques'], $totalsPrev['uniques']),
            'varBooking' => $this->reports->variation($totals['booking_clicks'], $totalsPrev['booking_clicks']),
            'series' => $this->reports->timeSeries($hotel->id, $start, $end),
            'topCountries' => $this->reports->topCountries($hotel->id, $start, $end, 10),
            'topReferrers' => $this->reports->topReferrers($hotel->id, $start, $end, 10),
            'topPages' => $this->reports->topPages($hotel->id, $start, $end, 10),
            'devices' => $this->reports->devices($hotel->id, $start, $end),
        ];

        if ($this->isInlineRequest($request)) {
            return view('admin.analytics.partials.detail-body', $data);
        }

        return view('admin.analytics.hotel', $data);
    }

    /**
     * Reinicia a cero las estadísticas de un hotel: borra todos sus eventos de
     * analytics (las gráficas y totales se calculan desde analytics_events).
     */
    public function resetHotel(Request $request, Hotel $hotel)
    {
        $deleted = DB::table('analytics_events')->where('hotel_id', $hotel->id)->delete();

        AuditService::log('admin.analytics.hotel.reset', $hotel->id, datosNuevos: ['deleted' => $deleted]);

        return back()->with('flash_success', 'Estadísticas reiniciadas a cero ('.$deleted.' eventos borrados).');
    }

    private function isInlineRequest(Request $request): bool
    {
        return $request->header('X-Inline') === '1';
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: int}
     */
    private function resolveRange(Request $request): array
    {
        $request->validate([
            'range' => ['nullable', Rule::in([7, 30, 90, 365])],
        ]);
        $range = (int) $request->input('range', 30);
        $end = Carbon::today();
        $start = $end->copy()->subDays($range - 1);
        return [$start, $end, $range];
    }
}
