<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Services\Analytics\AnalyticsReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

/**
 * Dashboard de analytics para el cliente del hotel.
 * Solo muestra datos de SU hotel (resuelto desde auth('hotel')->user()->hotel).
 */
class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsReportService $reports)
    {
    }

    public function index(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;

        $request->validate([
            'range' => ['nullable', Rule::in([7, 30, 90, 365])],
        ]);
        $range = (int) $request->input('range', 30);
        $end = Carbon::today();
        $start = $end->copy()->subDays($range - 1);
        [$prevStart, $prevEnd] = $this->reports->previousPeriod($start, $end);

        $totals = $this->reports->totals($hotel->id, $start, $end);
        $totalsPrev = $this->reports->totals($hotel->id, $prevStart, $prevEnd);
        $conversion = $totals['pageviews'] > 0
            ? round(($totals['booking_clicks'] / $totals['pageviews']) * 100, 2)
            : 0;

        $data = [
            'hotel' => $hotel,
            // Vista del cliente: métricas reducidas (visitas, únicas, clics en reservar).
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
            'topCountries' => $this->reports->topCountries($hotel->id, $start, $end, 8),
            'topReferrers' => $this->reports->topReferrers($hotel->id, $start, $end, 8),
            'topPages' => $this->reports->topPages($hotel->id, $start, $end, 8),
            'devices' => $this->reports->devices($hotel->id, $start, $end),
        ];

        if ($request->header('X-Inline') === '1') {
            return view('admin.analytics.partials.detail-body', $data);
        }

        return view('hotel.analytics.index', $data);
    }
}
