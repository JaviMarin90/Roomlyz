<?php

namespace App\Console\Commands;

use App\Models\AnalyticsEvent;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Borra eventos crudos de analytics más antiguos que N días.
 *
 * NO toca analytics_daily_stats: los agregados diarios se mantienen
 * indefinidamente (son ligeros, ~1 fila por hotel por día).
 * Solo limpia la tabla pesada analytics_events.
 *
 * Por defecto retención: 365 días.
 */
class PruneAnalyticsEvents extends Command
{
    protected $signature = 'analytics:prune
                            {--days=365 : Días de retención de eventos crudos}';

    protected $description = 'Borra eventos de analytics más antiguos que N días (default 365)';

    public function handle(): int
    {
        $days = max(30, (int) $this->option('days')); // mínimo 30 días por seguridad
        $cutoff = Carbon::now()->subDays($days);

        $this->info("Borrando eventos de analytics anteriores a {$cutoff->toDateString()}...");

        // Borrado por lotes para no bloquear la tabla en producción
        $deletedTotal = 0;
        do {
            $deleted = AnalyticsEvent::where('created_at', '<', $cutoff)->limit(5000)->delete();
            $deletedTotal += $deleted;
            if ($deleted > 0) {
                $this->line("  → {$deleted} filas borradas (acumulado: {$deletedTotal})");
            }
        } while ($deleted > 0);

        $this->info("Hecho. Total borrado: {$deletedTotal} filas.");
        return self::SUCCESS;
    }
}
