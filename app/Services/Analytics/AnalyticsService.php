<?php

namespace App\Services\Analytics;

use App\Models\AnalyticsEvent;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * API principal del sistema de analytics.
 *
 * Uso típico:
 *   $analytics->trackPageview($request, $hotel, $extra);
 *   $analytics->trackClick($request, $hotel, 'booking_click');
 *
 * Filtros automáticos:
 *   - Bots (por user agent)
 *
 * Analítica de primera parte, sin cookies ni datos personales (visitante con
 * hash que rota a diario): se cuentan todas las visitas/clics, no se descarta
 * por DNT/Sec-GPC.
 */
class AnalyticsService
{
    public function __construct(
        private VisitorHasher $hasher,
        private GeoIpService $geo,
        private UserAgentParser $uaParser,
        private ReferrerParser $referrerParser,
    ) {
    }

    /**
     * Registra una pageview.
     */
    public function trackPageview(Request $request, ?Hotel $hotel, array $extra = []): void
    {
        $this->track($request, $hotel, 'pageview', $extra);
    }

    /**
     * Registra un clic en un elemento trackable (booking, phone, email, whatsapp).
     */
    public function trackClick(Request $request, ?Hotel $hotel, string $eventType, array $extra = []): void
    {
        $allowed = ['booking_click', 'phone_click', 'email_click', 'whatsapp_click'];
        if (! in_array($eventType, $allowed, true)) {
            return;
        }
        $this->track($request, $hotel, $eventType, $extra);
    }

    private function track(Request $request, ?Hotel $hotel, string $eventType, array $extra): void
    {
        try {
            $ua = (string) $request->userAgent();
            $parsed = $this->uaParser->parse($ua);

            // Filtra bots
            if ($parsed['is_bot']) {
                return;
            }

            // Nota: NO descartamos por DNT/Sec-GPC. Es analítica de primera parte,
            // agregada, sin cookies ni datos personales (visitante con hash que rota
            // a diario), así que contamos todas las visitas y clics.

            $ip = $request->ip() ?? '';
            $geo = $this->geo->lookup($ip, $this->headersToArray($request));
            $referer = $this->referrerParser->parse($request->header('referer'), $request->getHost());
            $visitorHash = $this->hasher->hash($ip, $ua);

            AnalyticsEvent::create([
                'hotel_id' => $hotel?->id,
                'event_type' => $eventType,
                'path' => $this->normalizePath($extra['path'] ?? $request->path()),
                'locale' => $extra['locale'] ?? app()->getLocale(),
                'plan' => $extra['plan'] ?? null,
                'country_code' => $geo['country'],
                'city' => $geo['city'],
                'referrer_host' => $referer['host'],
                'referrer_type' => $referer['type'],
                'device_type' => $parsed['device'],
                'browser' => $parsed['browser'],
                'os' => $parsed['os'],
                'visitor_hash' => $visitorHash,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Nunca dejamos que un fallo de analytics rompa la request del usuario.
            Log::warning('Analytics track failed', ['err' => $e->getMessage(), 'event' => $eventType]);
        }
    }

    private function headersToArray(Request $request): array
    {
        $out = [];
        foreach ($request->headers->all() as $key => $values) {
            $out[$key] = $values[0] ?? null;
        }
        return $out;
    }

    private function normalizePath(string $path): string
    {
        // Quitamos query string si vino y limitamos longitud
        $path = strtok($path, '?') ?: '/';
        if ($path === '' || $path[0] !== '/') {
            $path = '/'.$path;
        }
        return substr($path, 0, 190);
    }
}
