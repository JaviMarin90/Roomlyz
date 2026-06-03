<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Obtiene la primera imagen para una búsqueda usando BING Images (scraping, sin
 * API). Bing devuelve la URL original de cada imagen en el atributo "murl" del
 * HTML, fácil de extraer y con muy pocos bloqueos (no necesita proxy en general).
 *
 * Ayuda interna del admin para rellenar rápido las imágenes del entorno/restauración.
 * Best-effort: si no encuentra nada, devuelve null y el admin sube la imagen a mano.
 * Si se configuran proxies en Ajustes, se usa uno al azar (opcional).
 */
class GoogleImageScraperService
{
    /** Último motivo de fallo (para mostrarlo al admin). */
    private ?string $lastError = null;

    public function __construct(private SettingsService $settings)
    {
    }

    /**
     * User-Agents ANTIGUOS a propósito. Con un UA moderno Bing sirve la página
     * nueva (cargada por JS) cuyo HTML trae sobre todo tiles de tendencias y
     * promociones (de ahí salían imágenes random como un calendario). Con un UA
     * legacy Bing devuelve el HTML simple con los resultados reales en "murl".
     */
    private const USER_AGENTS = [
        'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/41.0.2272.96',
        'Mozilla/5.0 (iPhone; CPU iPhone OS 10_3_3 like Mac OS X) AppleWebKit/603.3.8 (KHTML, like Gecko) Version/10.0 Mobile/14G60 Safari/602.1',
        'Mozilla/5.0 (Windows NT 6.1; Trident/7.0; rv:11.0) like Gecko',
    ];

    /** Motivo del último fallo (o null). */
    public function lastError(): ?string
    {
        return $this->lastError;
    }

    /** Primera URL de imagen para la búsqueda, o null si no se encuentra. */
    public function firstImage(string $query): ?string
    {
        $this->lastError = null;
        $query = trim($query);
        if ($query === '') {
            return null;
        }

        $url = 'https://www.bing.com/images/search?'.http_build_query([
            'q' => $query,
            'first' => '1',
            'safeSearch' => 'moderate',
        ]);

        $proxy = $this->randomProxy();

        // Probar con varios UAs legacy: si uno no devuelve imagen utilizable, el siguiente.
        foreach (self::USER_AGENTS as $userAgent) {
            $request = Http::withHeaders([
                'User-Agent' => $userAgent,
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
                'Upgrade-Insecure-Requests' => '1',
                'Referer' => 'https://www.bing.com/',
            ])->timeout(20)->withoutVerifying();

            if ($proxy) {
                $request = $request->withOptions(['proxy' => $proxy]);
            }

            try {
                $res = $request->get($url);
            } catch (\Throwable $e) {
                Log::warning('ImageScraper Bing: fallo de red', ['q' => $query, 'err' => $e->getMessage()]);
                $this->lastError = 'Error de red al consultar Bing Images.';
                continue;
            }

            if (! $res->ok()) {
                Log::warning('ImageScraper Bing: respuesta no OK', ['status' => $res->status()]);
                $this->lastError = 'Bing respondió '.$res->status().'. Reintenta o configura un proxy en Ajustes.';
                continue;
            }

            if ($image = $this->extractBingImage($res->body())) {
                return $image;
            }
        }

        return null;
    }

    /**
     * Extrae la primera URL de imagen real del HTML de Bing. Bing guarda la URL
     * original en "murl" dentro de los datos JSON (HTML-entity-encoded) de cada
     * resultado. Se descartan las miniaturas de Bing (dominios tse... y bing).
     */
    private function extractBingImage(string $html): ?string
    {
        // Formato habitual: ...&quot;murl&quot;:&quot;https://.../foto.jpg&quot;...
        preg_match_all('/&quot;murl&quot;:&quot;(https?:[^&]+)&quot;/', $html, $m);
        $candidates = $m[1] ?? [];

        // Por si el HTML viene sin codificar entidades: "murl":"https://..."
        if (empty($candidates) && preg_match_all('/"murl":"(https?:[^"]+)"/', $html, $m2)) {
            $candidates = $m2[1];
        }

        if (empty($candidates)) {
            $this->lastError = 'No se encontró ninguna imagen en Bing. Prueba con otra búsqueda.';
            return null;
        }

        foreach ($candidates as $raw) {
            $url = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $url = str_replace('\\/', '/', $url);
            if (! preg_match('#^https?://#i', $url)) {
                continue;
            }
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            // Descartar miniaturas/CDN de Bing.
            if ($host === '' || str_starts_with($host, 'tse') || str_contains($host, 'bing.net') || str_contains($host, 'bing.com')) {
                continue;
            }
            return $url;
        }

        $this->lastError = 'No se encontró ninguna imagen utilizable. Prueba con otra búsqueda.';
        return null;
    }

    /** Proxy aleatorio en formato Guzzle (http://user:pass@ip:port) o null. */
    private function randomProxy(): ?string
    {
        $raw = (string) $this->settings->get('image_scraper_proxies', '');
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
        if (empty($lines)) {
            return null;
        }

        // Formato por línea: ip:port:usuario:contraseña  (usuario:contraseña opcional).
        $parts = explode(':', $lines[array_rand($lines)]);
        if (count($parts) >= 4) {
            [$ip, $port, $user, $pass] = $parts;
            return 'http://'.rawurlencode($user).':'.rawurlencode($pass).'@'.$ip.':'.$port;
        }
        if (count($parts) === 2) {
            return 'http://'.$parts[0].':'.$parts[1];
        }

        return null;
    }
}
