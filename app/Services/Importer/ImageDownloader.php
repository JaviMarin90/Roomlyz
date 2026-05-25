<?php

namespace App\Services\Importer;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Descarga imágenes externas, las guarda en storage local del hotel,
 * y devuelve las URLs públicas servidas por nuestro propio dominio.
 *
 * Ventajas vs usar URLs externas:
 *   - Independencia: si la URL original cae, las fotos siguen
 *   - SEO: imágenes alojadas en el dominio del hotel
 *   - Privacy: no leakeas headers a Booking/Airbnb cada vez que se carga
 *   - Velocidad: servimos nosotros con cache + CDN si lo hay
 *
 * Convierte todas a JPEG (o conserva WebP si vienen así) y limita el peso.
 */
class ImageDownloader
{
    private const MAX_SIZE_BYTES = 10 * 1024 * 1024;  // 10 MB
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    /**
     * Descarga un array de URLs y devuelve las URLs locales públicas.
     *
     * @param string[] $urls
     * @param string $hotelSlug
     * @param int $maxImages Limite total (default 20)
     * @return string[] URLs locales relativas (ej: /storage/hotels/villa-dalias/abc.jpg)
     */
    public function downloadMany(array $urls, string $hotelSlug, int $maxImages = 20): array
    {
        $saved = [];
        $count = 0;

        foreach ($urls as $url) {
            if ($count >= $maxImages) break;
            $saved[] = $this->downloadOne($url, $hotelSlug);
            $count++;
        }

        return array_values(array_filter($saved));
    }

    public function downloadOne(string $url, string $hotelSlug): ?string
    {
        // Validar URL
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        try {
            $response = Http::timeout(20)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 RoomlyzImporter/1.0'])
                ->get($url);

            if (! $response->successful()) {
                Log::info('ImageDownloader non-200', ['url' => $url, 'status' => $response->status()]);
                return null;
            }

            $mime = strtolower(explode(';', (string) $response->header('Content-Type'))[0] ?? '');
            if (! in_array($mime, self::ALLOWED_MIMES, true)) {
                // Algunos servidores no devuelven el MIME, intentamos detectar por contenido
                $detected = $this->detectMimeFromBody($response->body());
                if (! $detected) {
                    Log::info('ImageDownloader skipped (mime not allowed)', ['url' => $url, 'mime' => $mime]);
                    return null;
                }
                $mime = $detected;
            }

            $body = $response->body();
            if (strlen($body) > self::MAX_SIZE_BYTES) {
                Log::info('ImageDownloader skipped (too large)', ['url' => $url, 'bytes' => strlen($body)]);
                return null;
            }

            $extension = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
                default => 'jpg',
            };

            $filename = Str::random(16).'.'.$extension;
            $safeSlug = preg_replace('/[^a-z0-9\-]/i', '', $hotelSlug);
            $path = "hotels/{$safeSlug}/{$filename}";

            Storage::disk('public')->put($path, $body);

            return '/storage/'.$path;
        } catch (\Throwable $e) {
            Log::warning('ImageDownloader failed', ['url' => $url, 'err' => $e->getMessage()]);
            return null;
        }
    }

    private function detectMimeFromBody(string $body): ?string
    {
        $head = substr($body, 0, 12);
        if (str_starts_with($head, "\xFF\xD8\xFF")) return 'image/jpeg';
        if (str_starts_with($head, "\x89PNG")) return 'image/png';
        if (str_starts_with($head, 'GIF8')) return 'image/gif';
        if (substr($head, 0, 4) === 'RIFF' && substr($head, 8, 4) === 'WEBP') return 'image/webp';
        return null;
    }
}
