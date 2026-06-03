<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Obtiene la primera imagen de Google Images para una búsqueda, usando un proxy
 * aleatorio de los configurados en Ajustes (image_scraper_proxies). Es una ayuda
 * interna del admin para rellenar rápido las imágenes del entorno/restauración.
 *
 * Best-effort: depende de los proxies y del HTML de Google (puede cambiar). Si no
 * encuentra nada, devuelve null y el admin sube la imagen a mano.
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

    /** Primera URL de imagen para la búsqueda, o null si no se encuentra. */
    public function firstImage(string $query): ?string
    {
        $this->lastError = null;

        $query = trim($query);
        if ($query === '') {
            return null;
        }

        // 1) API oficial de Google (Custom Search), si está configurada: lo más fiable.
        if ($url = $this->apiImage($query)) {
            return $url;
        }

        // 2) Respaldo: scraping de Google Images con proxy.
        return $this->scrapeImage($query);
    }

    /**
     * Google Custom Search JSON API con searchType=image. Devuelve la primera
     * imagen o null si no está configurada / falla. Necesita key + cx (Ajustes).
     */
    private function apiImage(string $query): ?string
    {
        $key = trim((string) $this->settings->get('google_cse_key', ''));
        $cx = trim((string) $this->settings->get('google_cse_cx', ''));
        if ($key === '' || $cx === '') {
            return null; // API no configurada → se intenta el scraping.
        }

        try {
            $res = Http::timeout(15)->get('https://www.googleapis.com/customsearch/v1', [
                'key' => $key,
                'cx' => $cx,
                'q' => $query,
                'searchType' => 'image',
                'num' => 5,
                'safe' => 'active',
            ]);
        } catch (\Throwable $e) {
            Log::warning('GoogleImageScraper API: fallo de red', ['q' => $query, 'err' => $e->getMessage()]);
            $this->lastError = 'Error de red al llamar a la API de Google.';
            return null;
        }

        if (! $res->ok()) {
            $apiMsg = (string) ($res->json('error.message') ?? '');
            Log::warning('GoogleImageScraper API: respuesta no OK', ['status' => $res->status(), 'error' => $apiMsg]);
            $this->lastError = 'API de Google ('.$res->status().'): '.($apiMsg !== '' ? $apiMsg : 'comprueba la API Key, que la "Custom Search API" esté habilitada y el CX.');
            return null;
        }

        foreach ((array) $res->json('items', []) as $item) {
            $link = $item['link'] ?? null;
            if (is_string($link) && preg_match('#^https?://#i', $link)) {
                return $link;
            }
        }

        $this->lastError = 'La API no devolvió imágenes para esa búsqueda. Prueba otra o añade más dominios al buscador (CX).';
        return null;
    }

    /** Scraping de Google Images con proxy (respaldo si no hay API configurada). */
    private function scrapeImage(string $query): ?string
    {
        $url = 'https://www.google.com/search?tbm=isch&q='.urlencode($query);

        $request = Http::withHeaders([
            // UA moderno: Google bloquea más los antiguos.
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language' => 'es-ES,es;q=0.9',
        ])->timeout(20)->withoutVerifying();

        if ($proxy = $this->randomProxy()) {
            $request = $request->withOptions(['proxy' => $proxy]);
        }

        try {
            $res = $request->get($url);
        } catch (\Throwable $e) {
            Log::warning('GoogleImageScraper: fallo de red', ['q' => $query, 'err' => $e->getMessage()]);
            return null;
        }

        if (! $res->ok()) {
            return null;
        }

        return $this->extractFirstImage($res->body());
    }

    /** Extrae la primera URL de imagen "real" (descarta miniaturas/logos de Google). */
    private function extractFirstImage(string $html): ?string
    {
        // 1) Estructura ACTUAL de Google: la URL original está en el parámetro
        //    imgurl= de los enlaces /imgres?...&imgurl=https://... (URL-encoded).
        if (preg_match_all('/\/imgres\?[^"]*imgurl=(https?[^&"]+)/i', $html, $m)) {
            foreach ($m[1] as $enc) {
                $url = urldecode(html_entity_decode($enc, ENT_QUOTES));
                if ($this->isUsableImage($url)) {
                    return $url;
                }
            }
        }

        // 2) Fallback: cualquier URL de imagen directa embebida en el HTML.
        if (preg_match_all('/https?:\/\/[^"\\\\\s]+?\.(?:jpg|jpeg|png|webp)/i', $html, $m2)) {
            foreach ($m2[0] as $candidate) {
                $url = html_entity_decode($candidate, ENT_QUOTES);
                if ($this->isUsableImage($url)) {
                    return $url;
                }
            }
        }

        return null;
    }

    /** True si es una URL http(s) y no es de un dominio de Google (miniaturas/logos). */
    private function isUsableImage(string $url): bool
    {
        if (! preg_match('#^https?://#i', $url)) {
            return false;
        }
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return false;
        }
        foreach (['google', 'gstatic', 'ggpht', 'googleusercontent'] as $bad) {
            if (str_contains($host, $bad)) {
                return false;
            }
        }

        return true;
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
