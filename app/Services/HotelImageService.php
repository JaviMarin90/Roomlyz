<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Http\UploadedFile;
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
