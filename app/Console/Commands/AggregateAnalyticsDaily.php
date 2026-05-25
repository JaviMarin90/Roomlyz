<?php

namespace App\Console\Commands;

use App\Models\AnalyticsDailyStat;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Agrega eventos del día anterior a la tabla daily_stats.
 *
 * Se programa para correr cada noche con:
 *   php artisan analytics:aggregate
 *
 * Acelera los dashboards x100 al evitar GROUP BY sobre la tabla de events,
 * que puede crecer a millones de filas.
 *
 * Es idempotente: si se ejecuta dos veces el mismo día, el segundo run
 * sobrescribe la fila con los mismos datos.
 */
class AggregateAnalyticsDaily extends Command
{
    protected $signature = 'analytics:aggregate
                            {--date= : Fecha YYYY-MM-DD a agregar (por defecto, ayer)}
                            {--days=1 : Número de días hacia atrás desde --date}';

    protected $description = 'Agrega los eventos de analytics al resumen diario por hotel';

    public function handle(): int
    {
        $endDate = $this->option('date')
            ? Carbon::parse($this->option('date'))->startOfDay()
            : Carbon::yesterday();

        $days = max(1, (int) $this->option('days'));
        $startDate = (clone $endDate)->subDays($days - 1);

        for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
            $this->aggregateDay($d);
        }

        $this->info('Hecho.');
        return self::SUCCESS;
    }

    private function aggregateDay(Carbon $date): void
    {
        $start = $date->copy()->startOfDay();
        $end = $date->copy()->endOfDay();

        $this->line("Agregando {$start->toDateString()}...");

        // Una sola query con GROUP BY hotel_id (NULL = marketing)
        $rows = DB::table('analytics_events')
            ->selectRaw('
                hotel_id,
                SUM(CASE WHEN event_type = "pageview" THEN 1 ELSE 0 END) as pageviews,
                COUNT(DISTINCT CASE WHEN event_type = "pageview" THEN visitor_hash END) as uniques,
                SUM(CASE WHEN event_type = "booking_click" THEN 1 ELSE 0 END) as booking_clicks,
                SUM(CASE WHEN event_type = "phone_click" THEN 1 ELSE 0 END) as phone_clicks,
                SUM(CASE WHEN event_type = "email_click" THEN 1 ELSE 0 END) as email_clicks,
                SUM(CASE WHEN event_type = "whatsapp_click" THEN 1 ELSE 0 END) as whatsapp_clicks
            ')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('hotel_id')
            ->get();

        foreach ($rows as $row) {
            AnalyticsDailyStat::updateOrCreate(
                ['hotel_id' => $row->hotel_id, 'date' => $start->toDateString()],
                [
                    'pageviews' => (int) $row->pageviews,
                    'uniques' => (int) $row->uniques,
                    'booking_clicks' => (int) $row->booking_clicks,
                    'phone_clicks' => (int) $row->phone_clicks,
                    'email_clicks' => (int) $row->email_clicks,
                    'whatsapp_clicks' => (int) $row->whatsapp_clicks,
                ]
            );
        }

        $this->info("  → {$rows->count()} filas agregadas para {$start->toDateString()}");
    }
}
