<?php

namespace App\Services\Importer;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Procesador de imágenes externas:
 *   - Descarga la imagen
 *   - Quita EXIF al re-codificar (privacy + tamaño)
 *   - Escala 110% (parece "original" y no "robado de Booking")
 *   - Convierte a WebP (mejor compresión + SEO)
 *   - Nombre aleatorio
 *
 * Requiere extensión GD compilada con WebP (php-gd + libwebp).
 * Si no hay GD-WebP disponible, fallback a JPEG.
 */
class ImageProcessor
{
    private const MAX_SIZE_BYTES = 12 * 1024 * 1024;
    private const SCALE_FACTOR = 1.10;
    private const QUALITY = 82;

    /**
     * Procesa N URLs y devuelve las URLs locales servidas por nuestro dominio.
     *
     * @param string[] $urls
     * @param string $hotelSlug
     * @return string[]
     */
    public function processMany(array $urls, string $hotelSlug, int $maxImages = 20): array
    {
        $out = [];
        $count = 0;
        foreach ($urls as $url) {
            if ($count >= $maxImages) break;
            $local = $this->processOne($url, $hotelSlug);
            if ($local) $out[] = $local;
            $count++;
        }
        return $out;
    }

    public function processOne(string $url, string $hotelSlug): ?string
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)) return null;
        $scheme = parse_url($url, PHP_URL_SCHEME);
        if (! in_array($scheme, ['http','https'], true)) return null;

        try {
            $response = Http::timeout(20)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 RoomlyzImporter/1.0'])
                ->get($url);

            if (! $response->successful()) return null;
            $body = $response->body();
            if (strlen($body) > self::MAX_SIZE_BYTES) return null;

            // Crear imagen GD a partir del binario
            $img = @imagecreatefromstring($body);
            if ($img === false) return null;

            // Reescalar 110%
            $origW = imagesx($img);
            $origH = imagesy($img);
            $newW = (int) round($origW * self::SCALE_FACTOR);
            $newH = (int) round($origH * self::SCALE_FACTOR);

            $scaled = imagecreatetruecolor($newW, $newH);
            // Preservar transparencia
            imagealphablending($scaled, false);
            imagesavealpha($scaled, true);
            imagecopyresampled($scaled, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);

            // Escribir como webp si está disponible, si no jpg
            $safeSlug = preg_replace('/[^a-z0-9\-]/i', '', $hotelSlug);
            $filename = Str::random(16);
            $useWebp = function_exists('imagewebp');
            $ext = $useWebp ? 'webp' : 'jpg';
            $relPath = "hotels/{$safeSlug}/{$filename}.{$ext}";
            $absPath = Storage::disk('public')->path($relPath);

            // Asegurar directorio
            $dir = dirname($absPath);
            if (! is_dir($dir)) @mkdir($dir, 0755, true);

            $ok = $useWebp
                ? imagewebp($scaled, $absPath, self::QUALITY)
                : imagejpeg($scaled, $absPath, self::QUALITY);
            imagedestroy($scaled);

            if (! $ok) return null;

            return '/storage/'.$relPath;
        } catch (\Throwable $e) {
            Log::warning('ImageProcessor failed', ['url' => $url, 'err' => $e->getMessage()]);
            return null;
        }
    }
}
