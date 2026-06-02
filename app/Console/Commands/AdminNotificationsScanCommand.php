<?php

namespace App\Console\Commands;

use App\Models\AdminNotification;
use App\Models\Hotel;
use App\Services\AdminNotificationService;
use Illuminate\Console\Command;

class AdminNotificationsScanCommand extends Command
{
    protected $signature = 'admin:notifications-scan';

    protected $description = 'Genera notificaciones de demos a punto de expirar (1 día) sin convertir y purga las leídas de más de 7 días.';

    public function handle(): int
    {
        // 1) Demos que expiran en las próximas 24h y siguen sin convertir.
        $expiring = Hotel::query()
            ->where('estado', 'demo')
            ->where('estado_set_by_admin', false)
            ->where('plan_activo', '!=', 'booking')   // 'booking' es gratis permanente
            ->whereNotNull('demo_expires_at')
            ->whereBetween('demo_expires_at', [now(), now()->addDay()])
            ->get();

        foreach ($expiring as $hotel) {
            AdminNotificationService::demoExpiring($hotel, 1);
        }

        // 2) Purga de notificaciones leídas hace más de 7 días.
        $deleted = AdminNotification::whereNotNull('read_at')
            ->where('read_at', '<', now()->subDays(7))
            ->delete();

        $this->info("Demos por expirar notificadas: {$expiring->count()}. Notificaciones leídas purgadas: {$deleted}.");

        return self::SUCCESS;
    }
}
