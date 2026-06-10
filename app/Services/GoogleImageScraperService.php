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

        // El VPS (IP de datacenter) suele estar bloqueado por Bing, así que
        // vamos por proxies. Los barajamos y reintentamos con otro si el primero
        // falla o no devuelve resultados (máx 3 intentos para no tardar). Si no
        // hay proxies configurados, hacemos un único intento directo.
        $proxies = $this->proxies();
        shuffle($proxies);
        $attempts = array_slice($proxies ?: [null], 0, 3);

        foreach ($attempts as $proxy) {
            $usable = $this->collectImages($query, $proxy);
            if (! empty($usable)) {
                // $skip permite pedir "otra imagen"; si se pasa del final, vuelve a la primera.
                return $usable[$skip % count($usable)];
            }
        }

        $this->lastError = $this->lastError
            ?: 'No se encontró ninguna imagen. Revisa los proxies en Ajustes o prueba con otra búsqueda.';
        return null;
    }

    /**
     * Recopila las URLs de imagen para una búsqueda usando un proxy concreto
     * (o directo si es null). Hace un warm-up a la página de búsqueda para fijar
     * las cookies de sesión y luego pide el endpoint async; fusiona ambos.
     *
     * @return string[]
     */
    private function collectImages(string $query, ?string $proxy): array
    {
        $jar = new CookieJar();
        $searchUrl = 'https://www.bing.com/images/search?'.http_build_query([
            'q' => $query,
            'form' => 'HDRSC2',
            'first' => '1',
        ]);

        $usable = [];
        if ($warm = $this->fetch($searchUrl, $jar, $proxy, null)) {
            $usable = $this->extractUsable($warm);
        }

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

        return array_values(array_unique($usable));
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
            ->timeout(12)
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

    /**
     * Lista de proxies configurados en Ajustes, en formato Guzzle
     * (http://user:pass@ip:port). Una línea por proxy: ip:port:usuario:contraseña
     * (usuario:contraseña opcional).
     *
     * @return string[]
     */
    private function proxies(): array
    {
        $raw = (string) $this->settings->get('image_scraper_proxies', '');
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw))));
        $out = [];
        foreach ($lines as $line) {
            $parts = explode(':', $line);
            if (count($parts) >= 4) {
                [$ip, $port, $user, $pass] = $parts;
                $out[] = 'http://'.rawurlencode($user).':'.rawurlencode($pass).'@'.$ip.':'.$port;
            } elseif (count($parts) === 2) {
                $out[] = 'http://'.$parts[0].':'.$parts[1];
            }
        }
        return $out;
    }
}
