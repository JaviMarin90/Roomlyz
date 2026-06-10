<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HotelImageService
{
    /** Disco configurado en config/filesystems.php */
    private const DISK = 'hotels';

    /**
     * Sube una imagen a storage/hotels/{hotelId}/ con un nombre aleatorio
     * (NUNCA el original — evita path traversal y colisiones).
     *
     * Devuelve la ruta relativa al disco (ej: "12/a8f7e6.jpg") que se almacena
     * en hotel_content.galeria_fotos para servir luego desde /hotels/12/a8f7e6.jpg.
     */
    public function store(Hotel $hotel, UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        // Sanitiza extensión por si MIME y extension client divergen
        $extension = match (true) {
            $file->getMimeType() === 'image/jpeg' => 'jpg',
            $file->getMimeType() === 'image/png' => 'png',
            $file->getMimeType() === 'image/webp' => 'webp',
            default => in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) ? $extension : 'jpg',
        };

        $filename = Str::random(24).'.'.$extension;
        $relativePath = $hotel->id.'/'.$filename;

        Storage::disk(self::DISK)->putFileAs(
            (string) $hotel->id,
            $file,
            $filename,
            'public'
        );

        return $relativePath;
    }

    /**
     * Guarda un PDF (carta del restaurante) en storage/hotels/{id}/ con nombre
     * aleatorio. Devuelve la ruta relativa al disco ("{id}/carta-xxxx.pdf").
     */
    public function storePdf(Hotel $hotel, UploadedFile $file): string
    {
        $filename = 'carta-'.Str::random(20).'.pdf';

        Storage::disk(self::DISK)->putFileAs(
            (string) $hotel->id,
            $file,
            $filename,
            'public'
        );

        return $hotel->id.'/'.$filename;
    }

    /**
     * Procesa y guarda el logo del hotel: redimensiona a un máximo razonable y lo
     * convierte a WebP (manteniendo transparencia). Devuelve la URL pública
     * servible directamente (/hotels/{id}/logo-xxx.webp).
     */
    public function storeLogo(Hotel $hotel, UploadedFile $file): string
    {
        $img = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if ($img === false) {
            throw new \RuntimeException('Imagen de logo inválida');
        }

        $origW = imagesx($img);
        $origH = imagesy($img);
        $maxW = 480;                                  // suficiente para retina; el ancho mostrado lo fija logo_width
        $newW = min($origW, $maxW);
        $newH = (int) round($origH * ($newW / $origW));

        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        imagecopyresampled($canvas, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($img);

        $useWebp = function_exists('imagewebp');
        $ext = $useWebp ? 'webp' : 'png';
        $relative = $hotel->id.'/logo-'.Str::random(10).'.'.$ext;
        $absolute = Storage::disk(self::DISK)->path($relative);
        if (! is_dir(dirname($absolute))) {
            @mkdir(dirname($absolute), 0755, true);
        }

        $useWebp ? imagewebp($canvas, $absolute, 90) : imagepng($canvas, $absolute);
        imagedestroy($canvas);

        return '/hotels/'.$relative;
    }

    /**
     * Genera un favicon.ico propio del hotel a partir de un icono subido (idealmente 1:1).
     * Recorta al cuadrado centrado, lo escala a 16/32/48 px y los empaqueta en un .ico
     * (payloads PNG, compatible con los navegadores actuales). Conserva transparencia.
     * Devuelve la URL pública servible directamente (/hotels/{id}/favicon-xxx.ico).
     */
    public function storeFavicon(Hotel $hotel, UploadedFile $file): string
    {
        $img = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if ($img === false) {
            throw new \RuntimeException('Imagen de favicon inválida');
        }

        // Recorte cuadrado centrado: aunque no sea 1:1, no se deforma.
        $w = imagesx($img);
        $h = imagesy($img);
        $side = min($w, $h);
        $srcX = (int) (($w - $side) / 2);
        $srcY = (int) (($h - $side) / 2);

        $pngs = [];
        foreach ([16, 32, 48] as $size) {
            $canvas = imagecreatetruecolor($size, $size);
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
            imagecopyresampled($canvas, $img, 0, 0, $srcX, $srcY, $size, $size, $side, $side);
            ob_start();
            imagepng($canvas);
            $pngs[$size] = ob_get_clean();
            imagedestroy($canvas);
        }
        imagedestroy($img);

        $relative = $hotel->id.'/favicon-'.Str::random(10).'.ico';
        $absolute = Storage::disk(self::DISK)->path($relative);
        if (! is_dir(dirname($absolute))) {
            @mkdir(dirname($absolute), 0755, true);
        }
        file_put_contents($absolute, $this->packIco($pngs));

        return '/hotels/'.$relative;
    }

    /**
     * Empaqueta varios PNG (clave = lado en px) en el formato contenedor ICO.
     * Cabecera (6 bytes) + un ICONDIRENTRY (16 bytes) por imagen + los PNG concatenados.
     */
    private function packIco(array $pngs): string
    {
        $count = count($pngs);
        $header = pack('vvv', 0, 1, $count);            // reservado, tipo (1 = icono), nº imágenes
        $entries = '';
        $images = '';
        $offset = 6 + $count * 16;                       // los datos empiezan tras cabecera + directorio
        foreach ($pngs as $size => $png) {
            $len = strlen($png);
            $dim = $size >= 256 ? 0 : $size;             // 0 representa 256 px en ICO
            $entries .= pack('CCCCvvVV', $dim, $dim, 0, 0, 1, 32, $len, $offset);
            $images .= $png;
            $offset += $len;
        }

        return $header.$entries.$images;
    }

    /**
     * Descarga una imagen desde una URL externa, la optimiza (redimensiona a un
     * máximo razonable, quita EXIF al recodificar y convierte a WebP) y la guarda
     * en el disco del hotel. Devuelve la ruta relativa ("{id}/archivo.webp") o null
     * si falla. Pensado para importar imágenes de entorno/restauración por URL.
     */
    public function storeFromUrl(Hotel $hotel, string $url): ?string
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        if (! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
            return null;
        }

        try {
            $response = Http::timeout(20)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 RoomlyzImporter/1.0'])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }
            $body = $response->body();
            if ($body === '' || strlen($body) > 12 * 1024 * 1024) {
                return null;
            }

            return $this->storeImageBytes($hotel, $body);
        } catch (\Throwable $e) {
            Log::warning('HotelImageService::storeFromUrl failed', ['url' => $url, 'err' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Decodifica una imagen embebida en data URI (data:image/...;base64,XXXX),
     * la optimiza y la guarda igual que storeFromUrl. Devuelve la ruta relativa
     * ("{id}/archivo.webp") o null si no es un data URI de imagen válido.
     */
    public function storeFromData(Hotel $hotel, string $dataUri): ?string
    {
        if (! preg_match('#^data:image/[a-z0-9.+-]+;base64,#i', $dataUri)) {
            return null;
        }
        $base64 = substr($dataUri, strpos($dataUri, ',') + 1);
        $body = base64_decode($base64, true);
        if ($body === false || $body === '' || strlen($body) > 12 * 1024 * 1024) {
            return null;
        }

        try {
            return $this->storeImageBytes($hotel, $body);
        } catch (\Throwable $e) {
            Log::warning('HotelImageService::storeFromData failed', ['err' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Optimiza unos bytes de imagen (redimensiona a un máximo razonable, quita
     * EXIF al recodificar y convierte a WebP) y los guarda en el disco del hotel.
     * Devuelve la ruta relativa ("{id}/archivo.webp") o null si falla.
     */
    private function storeImageBytes(Hotel $hotel, string $body): ?string
    {
        $img = @imagecreatefromstring($body);
        if ($img === false) {
            return null;
        }

        $origW = imagesx($img);
        $origH = imagesy($img);
        $maxW = 1600;                                   // suficiente para web; evita imágenes enormes
        $newW = max(1, min($origW, $maxW));
        $newH = (int) round($origH * ($newW / $origW));

        $canvas = imagecreatetruecolor($newW, $newH);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($img);

        $useWebp = function_exists('imagewebp');
        $ext = $useWebp ? 'webp' : 'jpg';
        $relative = $hotel->id.'/'.Str::random(24).'.'.$ext;
        $absolute = Storage::disk(self::DISK)->path($relative);
        if (! is_dir(dirname($absolute))) {
            @mkdir(dirname($absolute), 0755, true);
        }

        $ok = $useWebp ? imagewebp($canvas, $absolute, 82) : imagejpeg($canvas, $absolute, 82);
        imagedestroy($canvas);

        return $ok ? $relative : null;
    }

    /**
     * Borra una imagen del disco. Path relativo dentro del disco.
     * Devuelve true si se borró (o no existía).
     */
    public function delete(Hotel $hotel, string $relativePath): bool
    {
        // Bloquea cualquier intento de salir del directorio del hotel
        $normalized = ltrim($relativePath, '/');
        if (! str_starts_with($normalized, $hotel->id.'/')) {
            return false;
        }
        if (str_contains($normalized, '..')) {
            return false;
        }

        if (! Storage::disk(self::DISK)->exists($normalized)) {
            return true;
        }

        return Storage::disk(self::DISK)->delete($normalized);
    }
}
