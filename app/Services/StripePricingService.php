<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Sincroniza los precios de Stripe (fuente de verdad) y los cachea 24h en local.
 *
 * Flujo:
 *  1. Lee los 5 price IDs definidos en config('services.stripe.prices.*').
 *  2. Llama Stripe API una vez por price, obtiene unit_amount / currency / interval.
 *  3. Devuelve estructura unificada por plan e intervalo.
 *  4. Si Stripe no responde, fallback a los valores numéricos definidos en .env
 *     (ROOMLYZ_PLAN_BASIC_PRICE, ROOMLYZ_PLAN_PREMIUM_PRICE, ROOMLYZ_RECOVERY_PRICE).
 *
 * Refresco manual:  php artisan stripe:sync-prices
 */
class StripePricingService
{
    private const CACHE_KEY = 'roomlyz:stripe_prices_v1';
    private const CACHE_TTL_SECONDS = 86400; // 24h

    public function __construct(private StripeService $stripe)
    {
    }

    /**
     * Estructura completa de precios.
     *
     * @return array{
     *   basic: array{monthly: ?array, yearly: ?array},
     *   premium: array{monthly: ?array, yearly: ?array},
     *   recovery: array{one_time: ?array}
     * }
     */
    public function prices(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL_SECONDS, fn () => $this->fetchFromStripe());
    }

    /**
     * Borra el cache y vuelve a llamar Stripe en el siguiente prices().
     */
    public function refresh(): array
    {
        Cache::forget(self::CACHE_KEY);
        return $this->prices();
    }

    /**
     * Devuelve un precio concreto por plan + intervalo.
     * $plan: 'basic' | 'premium' | 'recovery'
     * $interval: 'monthly' | 'yearly' | 'one_time'
     */
    public function priceFor(string $plan, string $interval): ?array
    {
        $prices = $this->prices();
        return $prices[$plan][$interval] ?? null;
    }

    /**
     * Importe en euros para mostrar al usuario (29.00 → 29).
     * Si es yearly, devuelve el importe anual.
     */
    public function amount(string $plan, string $interval): ?float
    {
        $price = $this->priceFor($plan, $interval);
        if (! $price) {
            return $this->fallbackAmount($plan, $interval);
        }
        return ((int) $price['unit_amount']) / 100;
    }

    /**
     * Importe MENSUAL equivalente (yearly / 12). Útil para mostrar "24,17€/mes" en el toggle anual.
     */
    public function monthlyEquivalent(string $plan): ?float
    {
        $yearly = $this->amount($plan, 'yearly');
        return $yearly ? round($yearly / 12, 2) : null;
    }

    /**
     * Ahorro al elegir anual vs 12 mensuales. Devuelve importe en euros (positivo).
     */
    public function annualSavings(string $plan): ?float
    {
        $monthly = $this->amount($plan, 'monthly');
        $yearly = $this->amount($plan, 'yearly');
        if (! $monthly || ! $yearly) {
            return null;
        }
        return max(0, round($monthly * 12 - $yearly, 2));
    }

    /**
     * Llama Stripe API por cada price configurado y devuelve la estructura.
     */
    private function fetchFromStripe(): array
    {
        $structure = [
            'basic' => ['monthly' => null, 'yearly' => null],
            'premium' => ['monthly' => null, 'yearly' => null],
            'recovery' => ['one_time' => null],
        ];

        $configured = config('services.stripe.prices', []);

        $map = [
            ['basic', 'monthly', $configured['basic']['monthly'] ?? null],
            ['basic', 'yearly', $configured['basic']['yearly'] ?? null],
            ['premium', 'monthly', $configured['premium']['monthly'] ?? null],
            ['premium', 'yearly', $configured['premium']['yearly'] ?? null],
            ['recovery', 'one_time', $configured['recovery'] ?? null],
        ];

        foreach ($map as [$plan, $interval, $priceId]) {
            if (! $priceId) {
                continue;
            }
            $structure[$plan][$interval] = $this->retrievePrice($priceId);
        }

        return $structure;
    }

    /**
     * Trae un Price de Stripe y normaliza el resultado.
     */
    private function retrievePrice(string $priceId): ?array
    {
        try {
            $price = $this->stripe->client()->prices->retrieve($priceId);
            return [
                'id' => $price->id,
                'unit_amount' => (int) $price->unit_amount,
                'currency' => strtolower((string) $price->currency),
                'interval' => $price->recurring->interval ?? null, // month, year, null si one_time
                'interval_count' => $price->recurring->interval_count ?? 1,
            ];
        } catch (\Throwable $e) {
            Log::warning('StripePricingService: no se pudo recuperar el price', [
                'price_id' => $priceId,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Fallback a los valores numéricos del .env cuando Stripe no responde.
     */
    private function fallbackAmount(string $plan, string $interval): ?float
    {
        $monthly = match ($plan) {
            'basic' => (int) config('roomlyz.plans.basic.price', 29),
            'premium' => (int) config('roomlyz.plans.premium.price', 59),
            'recovery' => (int) config('roomlyz.recovery_plan.price', 149),
            default => null,
        };

        if ($monthly === null) {
            return null;
        }

        return match ($interval) {
            'monthly' => (float) $monthly,
            'yearly' => (float) $monthly * 10, // misma fórmula que tus prices en Stripe (2 meses gratis)
            'one_time' => (float) $monthly,
            default => null,
        };
    }
}
