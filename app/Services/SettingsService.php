<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

/**
 * Ajustes globales del SaaS (clave/valor).
 *
 * Claves soportadas actualmente:
 *   - google_analytics_id  (ej: G-XXXXXXXXXX o GTM-XXXXXXX)
 *   - booking_affiliate_id (ej: 1234567 — el aid de Booking partners)
 *
 * Los hoteles pueden sobreescribir estos valores individualmente (columnas
 * homónimas en la tabla hotels). El método effectiveFor() devuelve el
 * valor final aplicable a un hotel concreto.
 */
class SettingsService
{
    private const CACHE_KEY = 'roomlyz:settings:all';
    private const CACHE_TTL = 300; // 5 minutos

    /**
     * Devuelve todos los settings como array key=>value.
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Setting::query()->pluck('value', 'key')->toArray();
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    /**
     * Guarda un set de pares key=>value, atómicamente.
     */
    public function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Valor efectivo para un hotel: si el hotel tiene su propio override
     * NO vacío, lo devuelve; si no, devuelve el valor global.
     */
    public function effectiveFor(?\App\Models\Hotel $hotel, string $key, mixed $default = null): mixed
    {
        if ($hotel) {
            $hotelValue = $hotel->getAttribute($key);
            if (! empty($hotelValue)) {
                return $hotelValue;
            }
        }
        return $this->get($key, $default);
    }
}
