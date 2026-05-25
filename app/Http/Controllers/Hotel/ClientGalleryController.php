<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\HotelContent;
use App\Services\DraftService;
use App\Services\Importer\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Galería de fotos del hotel.
 * Subir foto: se procesa (sin EXIF + resize + webp) y se añade a una galería temporal.
 * Save: crea un draft con el array final.
 */
class ClientGalleryController extends Controller
{
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    private const MAX_BYTES = 8 * 1024 * 1024;

    public function __construct(
        private DraftService $drafts,
        private ImageProcessor $imageProcessor,
    ) {
    }

    public function edit(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $content = HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $hotel->idioma_default ?? 'es'])->first();
        $gallery = $content && is_array($content->galeria_fotos) ? $content->galeria_fotos : [];

        return view('hotel.gallery.edit', [
            'hotel' => $hotel,
            'gallery' => $gallery,
        ]);
    }

    /**
     * Sube una foto (procesada: sin EXIF + scale 110% + webp) y devuelve la URL local en JSON.
     * NO modifica la galería todavía — el cliente acumula URLs y luego llama a save().
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],
        ]);
        $hotel = $request->user('hotel')->hotel;
        $file = $request->file('file');

        try {
            $body = file_get_contents($file->getRealPath());
            $img = @imagecreatefromstring($body);
            if ($img === false) {
                return response()->json(['error' => 'Imagen inválida'], 422);
            }

            $origW = imagesx($img);
            $origH = imagesy($img);
            $newW = (int) round($origW * 1.10);
            $newH = (int) round($origH * 1.10);
            $scaled = imagecreatetruecolor($newW, $newH);
            imagealphablending($scaled, false);
            imagesavealpha($scaled, true);
            imagecopyresampled($scaled, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($img);

            $safeSlug = preg_replace('/[^a-z0-9\-]/i', '', $hotel->slug);
            $filename = Str::random(16);
            $useWebp = function_exists('imagewebp');
            $ext = $useWebp ? 'webp' : 'jpg';
            $relPath = "hotels/{$safeSlug}/{$filename}.{$ext}";
            $absPath = Storage::disk('public')->path($relPath);
            if (! is_dir(dirname($absPath))) @mkdir(dirname($absPath), 0755, true);

            $ok = $useWebp ? imagewebp($scaled, $absPath, 82) : imagejpeg($scaled, $absPath, 82);
            imagedestroy($scaled);
            if (! $ok) return response()->json(['error' => 'No se pudo guardar'], 500);

            return response()->json(['url' => '/storage/'.$relPath]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Guarda la galería propuesta (array de URLs ordenadas). Crea draft.
     */
    public function save(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $user = $request->user('hotel');

        $data = $request->validate([
            'gallery' => ['nullable', 'array', 'max:30'],
            'gallery.*' => ['string', 'max:500'],
        ]);

        $draft = $this->drafts->proposeGallery($hotel, $data['gallery'] ?? [], $user);

        return redirect()->route('hotel.gallery.edit')
            ->with('flash_success', $draft ? 'Galería enviada para aprobación.' : 'No detectamos cambios.');
    }
}
