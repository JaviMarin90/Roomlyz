<?php

namespace App\Services\Importer;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Descarga la URL pública de un alojamiento (Booking, Airbnb, Hoteles.com…)
 * y extrae todo lo que sea públicamente accesible vía:
 *   - Open Graph meta tags (og:title, og:description, og:image, og:locale…)
 *   - Schema.org JSON-LD (<script type="application/ld+json">)
 *   - meta tags estándar (description, keywords)
 *   - Microdatos itemprop (fallback)
 *
 * NO ejecuta JavaScript, NO usa headless browser. Solo HTML estático.
 * No es scraping agresivo: extrae los metadatos que las propias plataformas
 * publican intencionalmente para compartirse (SEO + social).
 *
 * Si Booking/Airbnb bloquean por user-agent, devolvemos parseo de Schema.org
 * o pedimos al admin que pegue el HTML manualmente.
 */
class HotelImporterService
{
    /**
     * Extrae datos de la URL pública.
     *
     * @return array{
     *   url:string, source:string,
     *   title:?string, description:?string,
     *   images:array<string>,
     *   address:?string, city:?string, country:?string,
     *   latitude:?float, longitude:?float,
     *   rating:?float, reviews_count:?int,
     *   property_type:?string,
     *   raw_html_excerpt:?string
     * }
     */
    public function importFromUrl(string $url): array
    {
        $html = $this->fetchHtml($url);
        if (! $html) {
            return $this->emptyResult($url, 'fetch_failed');
        }

        // Booking puede devolver HTML de 5+ MB. Limitamos para no reventar el regex.
        if (strlen($html) > 1_500_000) {
            $html = mb_substr($html, 0, 1_500_000);
        }

        // Subir límite de backtrack PCRE (HTML caótico de sitios grandes)
        $oldBacktrack = ini_get('pcre.backtrack_limit');
        $oldRecursion = ini_get('pcre.recursion_limit');
        ini_set('pcre.backtrack_limit', '5000000');
        ini_set('pcre.recursion_limit', '5000000');

        try {
            $parser = new HtmlMetaParser($html, $url);

            $result = [
                'url' => $url,
                'source' => $this->detectSource($url),
                'title' => $parser->title(),
                'description' => $parser->description(),
                'images' => $parser->images(),
                'address' => $parser->address(),
                'city' => $parser->city(),
                'country' => $parser->country(),
                'latitude' => $parser->latitude(),
                'longitude' => $parser->longitude(),
                'rating' => $parser->rating(),
                'reviews_count' => $parser->reviewCount(),
                'property_type' => $parser->propertyType(),
                'raw_html_excerpt' => mb_substr(strip_tags(mb_substr($html, 0, 80_000)), 0, 2000),
            ];
        } finally {
            ini_set('pcre.backtrack_limit', $oldBacktrack);
            ini_set('pcre.recursion_limit', $oldRecursion);
        }

        return $result;
    }

    private function fetchHtml(string $url): ?string
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'es-ES,es;q=0.9,en;q=0.8',
                'Accept-Encoding' => 'gzip, deflate, br',
            ])
                ->timeout(20)
                ->withOptions(['allow_redirects' => true, 'verify' => true])
                ->get($url);

            if (! $response->successful()) {
                Log::info('Importer fetch non-200', ['url' => $url, 'status' => $response->status()]);
                return null;
            }
            return $response->body();
        } catch (\Throwable $e) {
            Log::warning('Importer fetch failed', ['url' => $url, 'err' => $e->getMessage()]);
            return null;
        }
    }

    private function detectSource(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (str_contains($host, 'booking.com')) return 'booking';
        if (str_contains($host, 'airbnb.')) return 'airbnb';
        if (str_contains($host, 'hoteles.com') || str_contains($host, 'hotels.com')) return 'hotelescom';
        if (str_contains($host, 'expedia.')) return 'expedia';
        if (str_contains($host, 'vrbo.com')) return 'vrbo';
        if (str_contains($host, 'tripadvisor.')) return 'tripadvisor';
        return 'other';
    }

    private function emptyResult(string $url, string $reason): array
    {
        return [
            'url' => $url,
            'source' => $this->detectSource($url),
            'title' => null,
            'description' => null,
            'images' => [],
            'address' => null,
            'city' => null,
            'country' => null,
            'latitude' => null,
            'longitude' => null,
            'rating' => null,
            'reviews_count' => null,
            'property_type' => null,
            'raw_html_excerpt' => null,
            'error' => $reason,
        ];
    }
}
