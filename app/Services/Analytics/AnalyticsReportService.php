<?php

namespace App\Services\Analytics;

use App\Models\Hotel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Queries de lectura para los dashboards.
 *
 * Diseño:
 *   - Series temporales (gráfico) → desde analytics_daily_stats (rápido)
 *   - Top países/referrers/páginas → desde analytics_events (real-time, sin agregar)
 *
 * Todos los métodos aceptan $hotelId (null = global / marketing).
 * Los rangos por defecto son [start, end] inclusive.
 */
class AnalyticsReportService
{
    /** KPIs totales del rango. */
    public function totals(?int $hotelId, Carbon $start, Carbon $end): array
    {
        $row = DB::table('analytics_events')
            ->selectRaw('
                SUM(CASE WHEN event_type = "pageview" THEN 1 ELSE 0 END) as pageviews,
                COUNT(DISTINCT CASE WHEN event_type = "pageview" THEN visitor_hash END) as uniques,
                SUM(CASE WHEN event_type = "booking_click" THEN 1 ELSE 0 END) as booking_clicks,
                SUM(CASE WHEN event_type = "phone_click" THEN 1 ELSE 0 END) as phone_clicks,
                SUM(CASE WHEN event_type = "email_click" THEN 1 ELSE 0 END) as email_clicks,
                SUM(CASE WHEN event_type = "whatsapp_click" THEN 1 ELSE 0 END) as whatsapp_clicks
            ')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->when($hotelId === null, fn ($q) => $q->whereNull('hotel_id'))
            ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId))
            ->first();

        return [
            'pageviews' => (int) ($row->pageviews ?? 0),
            'uniques' => (int) ($row->uniques ?? 0),
            'booking_clicks' => (int) ($row->booking_clicks ?? 0),
            'phone_clicks' => (int) ($row->phone_clicks ?? 0),
            'email_clicks' => (int) ($row->email_clicks ?? 0),
            'whatsapp_clicks' => (int) ($row->whatsapp_clicks ?? 0),
        ];
    }

    /** Totales globales (suma de todos los hoteles). */
    public function totalsGlobal(Carbon $start, Carbon $end, bool $includeMarketing = true): array
    {
        $row = DB::table('analytics_events')
            ->selectRaw('
                SUM(CASE WHEN event_type = "pageview" THEN 1 ELSE 0 END) as pageviews,
                COUNT(DISTINCT CASE WHEN event_type = "pageview" THEN visitor_hash END) as uniques,
                SUM(CASE WHEN event_type = "booking_click" THEN 1 ELSE 0 END) as booking_clicks
            ')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->when(! $includeMarketing, fn ($q) => $q->whereNotNull('hotel_id'))
            ->first();

        return [
            'pageviews' => (int) ($row->pageviews ?? 0),
            'uniques' => (int) ($row->uniques ?? 0),
            'booking_clicks' => (int) ($row->booking_clicks ?? 0),
        ];
    }

    /** Serie temporal diaria para gráfico (date, pageviews, uniques, booking_clicks). */
    public function timeSeries(?int $hotelId, Carbon $start, Carbon $end): array
    {
        $rows = DB::table('analytics_events')
            ->selectRaw('
                DATE(created_at) as day,
                SUM(CASE WHEN event_type = "pageview" THEN 1 ELSE 0 END) as pageviews,
                COUNT(DISTINCT CASE WHEN event_type = "pageview" THEN visitor_hash END) as uniques,
                SUM(CASE WHEN event_type = "booking_click" THEN 1 ELSE 0 END) as booking_clicks
            ')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->when($hotelId === null, fn ($q) => $q->whereNull('hotel_id'))
            ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId))
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        // Rellena los días sin eventos con ceros
        $out = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $key = $d->toDateString();
            $row = $rows->get($key);
            $out[] = [
                'date' => $key,
                'pageviews' => (int) ($row->pageviews ?? 0),
                'uniques' => (int) ($row->uniques ?? 0),
                'booking_clicks' => (int) ($row->booking_clicks ?? 0),
            ];
        }
        return $out;
    }

    /** Serie temporal agregada de TODOS los hoteles (excluyendo marketing). */
    public function timeSeriesAllHotels(Carbon $start, Carbon $end): array
    {
        $rows = DB::table('analytics_events')
            ->selectRaw('
                DATE(created_at) as day,
                SUM(CASE WHEN event_type = "pageview" THEN 1 ELSE 0 END) as pageviews,
                COUNT(DISTINCT CASE WHEN event_type = "pageview" THEN visitor_hash END) as uniques,
                SUM(CASE WHEN event_type = "booking_click" THEN 1 ELSE 0 END) as booking_clicks
            ')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->whereNotNull('hotel_id')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->keyBy('day');

        $out = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $key = $d->toDateString();
            $row = $rows->get($key);
            $out[] = [
                'date' => $key,
                'pageviews' => (int) ($row->pageviews ?? 0),
                'uniques' => (int) ($row->uniques ?? 0),
                'booking_clicks' => (int) ($row->booking_clicks ?? 0),
            ];
        }
        return $out;
    }

    /** Top países por visitas. */
    public function topCountries(?int $hotelId, Carbon $start, Carbon $end, int $limit = 10): array
    {
        return DB::table('analytics_events')
            ->selectRaw('country_code, COUNT(*) as visits')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('event_type', 'pageview')
            ->whereNotNull('country_code')
            ->when($hotelId === null, fn ($q) => $q->whereNull('hotel_id'))
            ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId))
            ->groupBy('country_code')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get()
            ->map(fn ($r) => ['code' => $r->country_code, 'visits' => (int) $r->visits])
            ->all();
    }

    /** Top referrers (host + tipo + visitas). */
    public function topReferrers(?int $hotelId, Carbon $start, Carbon $end, int $limit = 10): array
    {
        return DB::table('analytics_events')
            ->selectRaw('referrer_host, referrer_type, COUNT(*) as visits')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('event_type', 'pageview')
            ->whereNotNull('referrer_host')
            ->when($hotelId === null, fn ($q) => $q->whereNull('hotel_id'))
            ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId))
            ->groupBy('referrer_host', 'referrer_type')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get()
            ->map(fn ($r) => [
                'host' => $r->referrer_host,
                'type' => $r->referrer_type,
                'visits' => (int) $r->visits,
            ])
            ->all();
    }

    /** Top páginas más visitadas. */
    public function topPages(?int $hotelId, Carbon $start, Carbon $end, int $limit = 10): array
    {
        return DB::table('analytics_events')
            ->selectRaw('path, COUNT(*) as visits')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('event_type', 'pageview')
            ->whereNotNull('path')
            ->when($hotelId === null, fn ($q) => $q->whereNull('hotel_id'))
            ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId))
            ->groupBy('path')
            ->orderByDesc('visits')
            ->limit($limit)
            ->get()
            ->map(fn ($r) => ['path' => $r->path, 'visits' => (int) $r->visits])
            ->all();
    }

    /** Distribución de dispositivos. */
    public function devices(?int $hotelId, Carbon $start, Carbon $end): array
    {
        return DB::table('analytics_events')
            ->selectRaw('device_type, COUNT(*) as visits')
            ->whereBetween('created_at', [$start->startOfDay(), $end->endOfDay()])
            ->where('event_type', 'pageview')
            ->when($hotelId === null, fn ($q) => $q->whereNull('hotel_id'))
            ->when($hotelId !== null, fn ($q) => $q->where('hotel_id', $hotelId))
            ->groupBy('device_type')
            ->orderByDesc('visits')
            ->get()
            ->map(fn ($r) => ['device' => $r->device_type, 'visits' => (int) $r->visits])
            ->all();
    }

    /** Ranking de hoteles por visitas (para dashboard admin). */
    public function hotelsRanking(Carbon $start, Carbon $end, int $limit = 20): array
    {
        return DB::table('analytics_events')
            ->join('hotels', 'hotels.id', '=', 'analytics_events.hotel_id')
            ->selectRaw('
                hotels.id, hotels.uuid, hotels.nombre, hotels.dominio_demo, hotels.dominio_custom,
                SUM(CASE WHEN event_type = "pageview" THEN 1 ELSE 0 END) as pageviews,
                COUNT(DISTINCT CASE WHEN event_type = "pageview" THEN visitor_hash END) as uniques,
                SUM(CASE WHEN event_type = "booking_click" THEN 1 ELSE 0 END) as booking_clicks
            ')
            ->whereBetween('analytics_events.created_at', [$start->startOfDay(), $end->endOfDay()])
            ->whereNotNull('analytics_events.hotel_id')
            ->groupBy('hotels.id', 'hotels.uuid', 'hotels.nombre', 'hotels.dominio_demo', 'hotels.dominio_custom')
            ->orderByDesc('pageviews')
            ->limit($limit)
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'uuid' => $r->uuid,
                'nombre' => $r->nombre,
                'domain' => $r->dominio_custom ?: $r->dominio_demo,
                'pageviews' => (int) $r->pageviews,
                'uniques' => (int) $r->uniques,
                'booking_clicks' => (int) $r->booking_clicks,
                'conversion' => $r->pageviews > 0 ? round(($r->booking_clicks / $r->pageviews) * 100, 2) : 0,
            ])
            ->all();
    }

    /** Calcula el rango previo equivalente para comparativa. */
    public function previousPeriod(Carbon $start, Carbon $end): array
    {
        $days = $start->diffInDays($end) + 1;
        return [
            $start->copy()->subDays($days),
            $start->copy()->subDay(),
        ];
    }

    /** Variación porcentual entre dos valores (para badge "+12%"). */
    public function variation(int $current, int $previous): array
    {
        if ($previous === 0) {
            return ['percent' => $current > 0 ? 100 : 0, 'direction' => $current > 0 ? 'up' : 'flat'];
        }
        $diff = (($current - $previous) / $previous) * 100;
        return [
            'percent' => round(abs($diff), 1),
            'direction' => $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'flat'),
        ];
    }
}
