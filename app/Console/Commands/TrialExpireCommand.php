<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Services\AuditService;
use Illuminate\Console\Command;

class TrialExpireCommand extends Command
{
    protected $signature = 'trial:expire';

    protected $description = 'Pasa a "suspendido" los hoteles cuyo trial (demo_expires_at) ha vencido y siguen sin suscripción activa.';

    public function handle(): int
    {
        $hotels = Hotel::query()
            ->where('estado', 'demo')
            // Si el admin ha forzado el estado manualmente, respetamos su decision
            // y NO expiramos automaticamente. Ver TenantMiddleware para el resto.
            ->where('estado_set_by_admin', false)
            // El plan 'booking' (Solo Booking, gratis) es permanente: nunca expira.
            ->where('plan_activo', '!=', 'booking')
            ->whereNotNull('demo_expires_at')
            ->where('demo_expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($hotels as $hotel) {
            $hotel->update(['estado' => 'suspendido']);
            AuditService::log('trial.expired', $hotel->id);
            $count++;
        }

        $this->info("Hoteles expirados: {$count}");
        return self::SUCCESS;
    }
}
