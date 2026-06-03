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
    public function __construct(private SettingsService $settings)
    {
    }

    /** Primera URL de imagen para la búsqueda, o null si no se encuentra. */
    public function firstImage(string $query): ?string
    {
        $query = trim($query);
        if ($query === '') {
            return null;
        }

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
