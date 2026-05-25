<?php

namespace App\Services\Analytics;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Resuelve la IP a país (ISO-2) y ciudad usando la base MaxMind GeoLite2.
 *
 * Fallback en cadena:
 *   1) MaxMind GeoLite2-City.mmdb (si está configurado y existe)
 *   2) Header Cloudflare CF-IPCountry (si la app está detrás de Cloudflare)
 *   3) null (no se guarda geo)
 *
 * El resultado se cachea 24h por IP para no abrir el .mmdb en cada request.
 */
class GeoIpService
{
    public function lookup(string $ip, array $headers = []): array
    {
        if (! $ip || $ip === '127.0.0.1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return ['country' => null, 'city' => null];
        }

        return Cache::remember(
            'geoip:'.sha1($ip),
            86400, // 24h
            fn () => $this->resolve($ip, $headers),
        );
    }

    private function resolve(string $ip, array $headers): array
    {
        // 1) MaxMind self-hosted (preferido)
        $dbPath = (string) config('roomlyz.geoip.mmdb_path', storage_path('app/geoip/GeoLite2-City.mmdb'));
        if (class_exists(\GeoIp2\Database\Reader::class) && is_readable($dbPath)) {
            try {
                $reader = new \GeoIp2\Database\Reader($dbPath);
                $record = $reader->city($ip);
                return [
                    'country' => $record->country->isoCode ?: null,
                    'city' => $record->city->name ?: null,
                ];
            } catch (\Throwable $e) {
                Log::debug('GeoIP MaxMind lookup failed', ['ip' => sha1($ip), 'err' => $e->getMessage()]);
            }
        }

        // 2) Header Cloudflare (si la app va detrás de CF)
        $cf = $headers['cf-ipcountry'] ?? $headers['CF-IPCountry'] ?? null;
        if ($cf && preg_match('/^[A-Z]{2}$/', $cf)) {
            return ['country' => $cf, 'city' => null];
        }

        return ['country' => null, 'city' => null];
    }
}
