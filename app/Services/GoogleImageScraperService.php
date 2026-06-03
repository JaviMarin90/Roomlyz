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
            // UA móvil antiguo: el HTML trae URLs de imagen embebidas, más fácil de parsear.
            'User-Agent' => 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/41.0.2272.96 Mobile Safari/537.36',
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

    /** Extrae la primera URL de imagen "real" (descarta miniaturas de Google). */
    private function extractFirstImage(string $html): ?string
    {
        if (! preg_match_all('/https?:\/\/[^"\\\\\s]+?\.(?:jpg|jpeg|png|webp)/i', $html, $m)) {
            return null;
        }

        foreach ($m[0] as $candidate) {
            $candidate = html_entity_decode($candidate, ENT_QUOTES);
            $host = strtolower((string) parse_url($candidate, PHP_URL_HOST));
            if ($host === ''
                || str_contains($host, 'google')
                || str_contains($host, 'gstatic')
                || str_contains($host, 'ggpht')) {
                continue;
            }
            return $candidate;
        }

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
