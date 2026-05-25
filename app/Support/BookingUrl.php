<?php

namespace App\Support;

use App\Models\Hotel;
use App\Services\SettingsService;

/**
 * Construye la URL final del botón "Reservar en Booking", añadiendo el
 * código de afiliado (aid=XXXXXXX) configurado para el hotel.
 *
 * Orden de prioridad:
 *   1) hotel.booking_affiliate_id (si está rellenado)
 *   2) setting global 'booking_affiliate_id' (admin → /ajustes)
 *   3) Sin aid (devuelve la URL tal cual)
 */
class BookingUrl
{
    /**
     * Devuelve la URL de Booking con el ?aid=XXX adecuado.
     *
     * @param string|null $bookingUrl URL original de la ficha Booking del hotel
     * @param Hotel|null  $hotel      Hotel para resolver el aid efectivo
     */
    public static function withAid(?string $bookingUrl, ?Hotel $hotel = null): ?string
    {
        if (! $bookingUrl) {
            return null;
        }

        // Validar que es una URL realmente de booking.com (defensa anti-open-redirect)
        $host = parse_url($bookingUrl, PHP_URL_HOST);
        if (! $host || ! preg_match('/(^|\.)booking\.com$/i', $host)) {
            // No es de Booking — devolvemos sin modificar
            return $bookingUrl;
        }

        $settings = app(SettingsService::class);
        $aid = $settings->effectiveFor($hotel, 'booking_affiliate_id');

        // Solo dígitos (ya está validado pero defensivo)
        if (! $aid || ! preg_match('/^\d{4,15}$/', $aid)) {
            return $bookingUrl;
        }

        // Añadir / sustituir el parámetro aid
        $parts = parse_url($bookingUrl);
        parse_str($parts['query'] ?? '', $query);
        $query['aid'] = $aid;

        $scheme = $parts['scheme'] ?? 'https';
        $hostPart = $parts['host'];
        $pathPart = $parts['path'] ?? '/';
        $newQuery = http_build_query($query);
        $fragment = isset($parts['fragment']) ? '#'.$parts['fragment'] : '';

        return $scheme.'://'.$hostPart.$pathPart.'?'.$newQuery.$fragment;
    }
}
