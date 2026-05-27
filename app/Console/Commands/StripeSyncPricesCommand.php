<?php

namespace App\Console\Commands;

use App\Services\StripePricingService;
use Illuminate\Console\Command;

class StripeSyncPricesCommand extends Command
{
    protected $signature = 'stripe:sync-prices';

    protected $description = 'Borra el cache de precios y vuelve a tirarlos de Stripe (fuente de verdad).';

    public function handle(StripePricingService $pricing): int
    {
        $this->info('Refrescando precios desde Stripe...');

        $prices = $pricing->refresh();

        foreach ($prices as $plan => $intervals) {
            foreach ($intervals as $interval => $data) {
                if (! $data) {
                    $this->warn(sprintf('  %s · %s — no configurado', $plan, $interval));
                    continue;
                }
                $this->line(sprintf(
                    '  %s · %s — %s€ (%s, %s)',
                    $plan,
                    $interval,
                    number_format($data['unit_amount'] / 100, 2, ',', '.'),
                    strtoupper($data['currency']),
                    $data['interval'] ?? 'one_time'
                ));
            }
        }

        $this->info('OK. Cache actualizado.');
        return self::SUCCESS;
    }
}
