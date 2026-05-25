<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\Analytics\AnalyticsReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __construct(private AnalyticsReportService $reports)
    {
    }

    public function index(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        // Stats últimos 30 días
        $end = Carbon::today();
        $start = $end->copy()->subDays(29);
        [$prevStart, $prevEnd] = $this->reports->previousPeriod($start, $end);

        $totals = $this->reports->totals($hotel->id, $start, $end);
        $totalsPrev = $this->reports->totals($hotel->id, $prevStart, $prevEnd);

        $conversion = $totals['pageviews'] > 0
            ? round(($totals['booking_clicks'] / $totals['pageviews']) * 100, 2)
            : 0;

        $subscription = Subscription::where('hotel_id', $hotel->id)
            ->whereIn('estado', ['active', 'trialing', 'past_due'])
            ->latest('current_period_start')
            ->first();

        $publishDomain = $hotel->dominio_custom ?: $hotel->dominio_demo;

        return view('hotel.dashboard', [
            'user' => $user,
            'hotel' => $hotel,
            'publishDomain' => $publishDomain,
            'subscription' => $subscription,
            'totals' => $totals,
            'varPageviews' => $this->reports->variation($totals['pageviews'], $totalsPrev['pageviews']),
            'varUniques' => $this->reports->variation($totals['uniques'], $totalsPrev['uniques']),
            'varBooking' => $this->reports->variation($totals['booking_clicks'], $totalsPrev['booking_clicks']),
            'conversion' => $conversion,
            'topCountries' => $this->reports->topCountries($hotel->id, $start, $end, 5),
        ]);
    }
}
