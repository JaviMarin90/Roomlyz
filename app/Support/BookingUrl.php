<?php

namespace App\Support;

use App\Models\Hotel;
use App\Services\SettingsService;

/**
 * Resuelve el botón "Reservar" del hotel:
 *  - URL final (con ?aid=XXX solo si la plataforma es Booking)
 *  - Texto del botón (configurable por hotel; si no, default según plataforma)
 *  - Plataforma detectada
 *
 * Defensa anti-open-redirect: la URL debe pertenecer al dominio esperado para
 * cada plataforma (booking.com, airbnb.*, hoteles.com, expedia.*, vrbo.com).
 */
class BookingUrl
{
    private const PLATFORM_HOSTS = [
        'booking' => ['booking.com'],
        'airbnb' => ['airbnb.com', 'airbnb.es', 'airbnb.it', 'airbnb.fr', 'airbnb.de', 'airbnb.co.uk'],
        'hotelescom' => ['hoteles.com', 'hotels.com'],
        'expedia' => ['expedia.com', 'expedia.es', 'expedia.it', 'expedia.fr', 'expedia.de', 'expedia.co.uk'],
        'vrbo' => ['vrbo.com'],
    ];

    private const DEFAULT_TEXTS = [
        'booking' => 'Reservar en Booking',
        'airbnb' => 'Ver en Airbnb',
        'hotelescom' => 'Reservar en Hoteles.com',
        'expedia' => 'Reservar en Expedia',
        'vrbo' => 'Reservar en Vrbo',
        'direct' => 'Reservar',
        'other' => 'Reservar',
    ];

    /**
     * @return array{url: ?string, text: ?string, platform: ?string}
     */
    public static function resolve(?Hotel $hotel): array
    {
        if (! $hotel) {
            return ['url' => null, 'text' => null, 'platform' => null];
        }

        // 1) Si el hotel tiene reservation_platform + reservation_url configurados, usamos eso
        $platform = $hotel->reservation_platform;
        $rawUrl = $hotel->reservation_url;

        // 2) Compatibilidad legado: si no, mira en hotel_content.booking_url (vieja fuente)
        if (! $rawUrl) {
            $rawUrl = optional($hotel->content($hotel->plan_activo ?? 'basic', $hotel->idioma_default ?? 'es'))->booking_url;
            if ($rawUrl && self::detectPlatform($rawUrl) === 'booking') {
                $platform = 'booking';
            }
        }

        if (! $rawUrl) {
            return ['url' => null, 'text' => null, 'platform' => null];
        }

        // Detecta plataforma si no estaba explícita
        if (! $platform) {
            $platform = self::detectPlatform($rawUrl) ?? 'other';
        }

        // Defensa anti-open-redirect: valida host vs plataforma esperada
        if (! self::hostMatchesPlatform($rawUrl, $platform)) {
            // No coincide: devolvemos la URL tal cual pero sin añadir AID
            return [
                'url' => $rawUrl,
                'text' => $hotel->reservation_button_text ?: (self::DEFAULT_TEXTS[$platform] ?? 'Reservar'),
                'platform' => $platform,
            ];
        }

        // Solo si plataforma = booking, añadimos el AID (afiliado)
        $url = $rawUrl;
        if ($platform === 'booking') {
            $url = self::injectAid($rawUrl, $hotel);
        }

        return [
            'url' => $url,
            'text' => $hotel->reservation_button_text ?: (self::DEFAULT_TEXTS[$platform] ?? 'Reservar'),
            'platform' => $platform,
        ];
    }

    /** Compatibilidad con el código antiguo. */
    public static function withAid(?string $bookingUrl, ?Hotel $hotel = null): ?string
    {
        if (! $bookingUrl || ! $hotel) {
            return $bookingUrl;
        }
        if (! self::hostMatchesPlatform($bookingUrl, 'booking')) {
            return $bookingUrl;
        }
        return self::injectAid($bookingUrl, $hotel);
    }

    private static function injectAid(string $url, Hotel $hotel): string
    {
        $settings = app(SettingsService::class);
        $aid = $settings->effectiveFor($hotel, 'booking_affiliate_id');

        if (! $aid || ! preg_match('/^\d{4,15}$/', $aid)) {
            return $url;
        }

        $parts = parse_url($url);
        parse_str($parts['query'] ?? '', $query);
        $query['aid'] = $aid;

        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? '';
        $path = $parts['path'] ?? '/';
        $newQuery = http_build_query($query);
        $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

        return $scheme.'://'.$host.$path.'?'.$newQuery.$fragment;
    }

    private static function detectPlatform(string $url): ?string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $host = preg_replace('/^www\./', '', $host);
        if (! $host) return null;

        foreach (self::PLATFORM_HOSTS as $platform => $hosts) {
            foreach ($hosts as $allowed) {
                if ($host === $allowed || str_ends_with($host, '.'.$allowed)) {
                    return $platform;
                }
            }
        }
        return null;
    }

    private static function hostMatchesPlatform(string $url, string $platform): bool
    {
        if (in_array($platform, ['direct', 'other'], true)) {
            return true; // libre
        }
        $detected = self::detectPlatform($url);
        return $detected === $platform;
    }
}
