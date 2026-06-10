<?php

namespace App\Services;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Obtiene una imagen para una búsqueda usando el endpoint asíncrono de BING
 * Images (images/async, scraping sin API). Ese endpoint devuelve directamente
 * el grid real de resultados (~35) con la URL original de cada imagen en el
 * atributo "murl"; la página normal images/search devuelve solo 1 random.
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

    /** Motivo del último fallo (o null). */
    public function lastError(): ?string
    {
        return $this->lastError;
    }

    /**
     * URL de imagen para la búsqueda, o null si no se encuentra.
     *
     * Usa el endpoint asíncrono de Bing (images/async): la página normal
     * images/search devuelve solo 1 resultado random sin cookies de sesión,
     * pero images/async sirve directamente el grid real (35 resultados
     * relevantes). $skip permite saltar las primeras N para pedir "otra imagen".
     */
    public function firstImage(string $query, int $skip = 0): ?string
    {
        $this->lastError = null;
        $query = trim($query);
        if ($query === '') {
            return null;
        }

        // Cookie jar compartido: el warm-up fija las cookies de sesión de Bing.
        // Sin sesión (típico desde IPs de datacenter como el VPS) Bing devuelve
        // una respuesta degradada con 1 imagen aleatoria; con sesión sirve el
        // grid real y relevante. Por eso primero pedimos la página de búsqueda.
        $jar = new CookieJar();
        $proxy = $this->randomProxy();

        $searchUrl = 'https://www.bing.com/images/search?'.http_build_query([
            'q' => $query,
            'form' => 'HDRSC2',
            'first' => '1',
        ]);

        $usable = [];

        // 1) Warm-up: fija cookies y, de paso, ya trae el grid completo.
        if ($warm = $this->fetch($searchUrl, $jar, $proxy, null)) {
            $usable = $this->extractUsable($warm);
        }

        // 2) Endpoint async con las cookies ya establecidas (más resultados).
        $asyncUrl = 'https://www.bing.com/images/async?'.http_build_query([
            'q' => $query,
            'first' => '0',
            'count' => '35',
            'relp' => '35',
            'scenario' => 'ImageBasicHover',
            'datsrc' => 'N_I',
            'layout' => 'RowBased',
            'mmasync' => '1',
            'safeSearch' => 'moderate',
        ]);
        if ($async = $this->fetch($asyncUrl, $jar, $proxy, $searchUrl)) {
            $usable = array_merge($usable, $this->extractUsable($async));
        }

        // Unificamos manteniendo el orden (warm-up primero).
        $usable = array_values(array_unique($usable));

        if (empty($usable)) {
            $this->lastError = $this->lastError ?: 'No se encontró ninguna imagen en Bing. Prueba con otra búsqueda.';
            return null;
        }

        // $skip permite pedir "otra imagen"; si se pasa del final, vuelve a la primera.
        return $usable[$skip % count($usable)];
    }

    /**
     * Hace una petición GET a Bing reutilizando el cookie jar (sesión) y, si hay,
     * un proxy. Devuelve el cuerpo HTML o null si falla.
     */
    private function fetch(string $url, CookieJar $jar, ?string $proxy, ?string $referer): ?string
    {
        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
            'Accept-Language' => 'es-ES,es;q=0.9,en;q=0.8',
        ];
        if ($referer) {
            $headers['Referer'] = $referer;
        }

        $request = Http::withHeaders($headers)
            ->withOptions(['cookies' => $jar])
            ->timeout(20)
            ->withoutVerifying();

        if ($proxy) {
            $request = $request->withOptions(['proxy' => $proxy]);
        }

        try {
            $res = $request->get($url);
        } catch (\Throwable $e) {
            Log::warning('ImageScraper Bing: fallo de red', ['url' => $url, 'err' => $e->getMessage()]);
            $this->lastError = 'Error de red al consultar Bing Images.';
            return null;
        }

        if (! $res->ok()) {
            Log::warning('ImageScraper Bing: respuesta no OK', ['status' => $res->status()]);
            $this->lastError = 'Bing respondió '.$res->status().'. Reintenta o configura un proxy en Ajustes.';
            return null;
        }

        return $res->body();
    }

    /**
     * Extrae las URLs reales de imagen del HTML de Bing. Bing guarda la URL
     * original en "murl" dentro de los datos JSON (HTML-entity-encoded) de cada
     * resultado. Se descartan las miniaturas de Bing (dominios tse... y bing).
     *
     * @return string[] URLs utilizables, en orden de aparición.
     */
    private function extractUsable(string $html): array
    {
        // Formato habitual: ...&quot;murl&quot;:&quot;https://.../foto.jpg&quot;...
        preg_match_all('/&quot;murl&quot;:&quot;(https?:[^&]+)&quot;/', $html, $m);
        $candidates = $m[1] ?? [];

        // Por si el HTML viene sin codificar entidades: "murl":"https://..."
        if (empty($candidates) && preg_match_all('/"murl":"(https?:[^"]+)"/', $html, $m2)) {
            $candidates = $m2[1];
        }

        $usable = [];
        foreach ($candidates as $raw) {
            $url = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $url = str_replace('\\/', '/', $url);
            if (! preg_match('#^https?://#i', $url)) {
                continue;
            }
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            if ($host === '' || str_starts_with($host, 'tse') || str_contains($host, 'bing.net') || str_contains($host, 'bing.com')) {
                continue;
            }
            $usable[] = $url;
        }

        return $usable;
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
