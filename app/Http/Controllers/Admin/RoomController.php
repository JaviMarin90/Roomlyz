<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomTranslation;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * CRUD de habitaciones/unidades por hotel.
 * En villas/apartamentos típicamente hay 1 sola room (la propia unidad).
 * En hoteles puede haber N (doble, triple, suite, etc.).
 */
class RoomController extends Controller
{
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    private const MAX_UPLOAD = 8 * 1024 * 1024; // 8 MB

    public function index(Hotel $hotel)
    {
        $hotel->load(['rooms.translations']);
        return view('admin.hotels.rooms.index', [
            'hotel' => $hotel,
            'locales' => array_keys(config('roomlyz.locales')),
        ]);
    }

    public function create(Hotel $hotel)
    {
        $room = new Room([
            'hotel_id' => $hotel->id,
            'orden' => (int) ($hotel->rooms()->max('orden') ?? 0) + 10,
            'publicado' => true,
        ]);
        return view('admin.hotels.rooms.edit', [
            'hotel' => $hotel,
            'room' => $room,
            'translations' => collect(),
            'locales' => array_keys(config('roomlyz.locales')),
            'isNew' => true,
        ]);
    }

    public function edit(Hotel $hotel, Room $room)
    {
        if ($room->hotel_id !== $hotel->id) abort(404);
        $room->load('translations');
        return view('admin.hotels.rooms.edit', [
            'hotel' => $hotel,
            'room' => $room,
            'translations' => $room->translations->keyBy('idioma'),
            'locales' => array_keys(config('roomlyz.locales')),
            'isNew' => false,
        ]);
    }

    public function store(Request $request, Hotel $hotel)
    {
        $data = $this->validateRoom($request, $hotel, null);

        $room = DB::transaction(function () use ($hotel, $data, $request) {
            $room = Room::create([
                'hotel_id' => $hotel->id,
                'slug' => $data['slug'],
                'orden' => $data['orden'] ?? 10,
                'capacity' => $data['capacity'] ?? null,
                'beds' => $data['beds'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'area_m2' => $data['area_m2'] ?? null,
                'reservation_url' => $data['reservation_url'] ?? null,
                'publicado' => (bool) ($data['publicado'] ?? true),
                'photos' => [],
            ]);

            $this->saveTranslations($room, $data['t'] ?? []);
            $this->processPhotos($room, $request);

            AuditService::log('room.create', $hotel->id, datosNuevos: ['slug' => $room->slug]);
            return $room;
        });

        return $this->afterSave($request, $hotel, $room, 'Habitación creada.');
    }

    public function update(Request $request, Hotel $hotel, Room $room)
    {
        if ($room->hotel_id !== $hotel->id) abort(404);
        $data = $this->validateRoom($request, $hotel, $room);

        DB::transaction(function () use ($room, $data, $request) {
            $room->update([
                'slug' => $data['slug'],
                'orden' => $data['orden'] ?? $room->orden,
                'capacity' => $data['capacity'] ?? null,
                'beds' => $data['beds'] ?? null,
                'bathrooms' => $data['bathrooms'] ?? null,
                'area_m2' => $data['area_m2'] ?? null,
                'reservation_url' => $data['reservation_url'] ?? null,
                'publicado' => (bool) ($data['publicado'] ?? true),
            ]);

            $this->saveTranslations($room, $data['t'] ?? []);
            $this->processPhotos($room, $request);
            $this->removeRequestedPhotos($room, $request);

            AuditService::log('room.update', $room->hotel_id, datosNuevos: ['slug' => $room->slug]);
        });

        return $this->afterSave($request, $hotel, $room, 'Habitación actualizada.');
    }

    /**
     * Tras guardar, vuelve a la URL de origen si es interna (p. ej. el editor premium),
     * o al editor de la habitación por defecto.
     */
    private function afterSave(Request $request, Hotel $hotel, Room $room, string $msg)
    {
        $to = (string) $request->input('redirect_to', '');
        if ($to !== '' && Str::startsWith($to, url('/'))) {
            return redirect($to)->with('flash_success', $msg);
        }
        return redirect()->route('admin.hotels.rooms.edit', [$hotel, $room])->with('flash_success', $msg);
    }

    public function destroy(Request $request, Hotel $hotel, Room $room)
    {
        if ($room->hotel_id !== $hotel->id) abort(404);

        // Borrar fotos locales
        foreach ((array) $room->photos as $url) {
            $this->deleteLocalPhoto($url);
        }
        $room->delete();
        AuditService::log('room.delete', $hotel->id);

        $to = (string) $request->input('redirect_to', '');
        if ($to !== '' && Str::startsWith($to, url('/'))) {
            return redirect($to)->with('flash_success', 'Habitación eliminada.');
        }
        return redirect()->route('admin.hotels.rooms.index', $hotel)
            ->with('flash_success', 'Habitación eliminada.');
    }

    private function validateRoom(Request $request, Hotel $hotel, ?Room $room): array
    {
        $locales = array_keys(config('roomlyz.locales'));
        $slugRule = ['required', 'string', 'min:2', 'max:80', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'];
        // Unicidad slug por hotel (excluyendo el actual si edita)
        if ($room) {
            $slugRule[] = Rule::unique('rooms', 'slug')
                ->where('hotel_id', $hotel->id)
                ->ignore($room->id);
        } else {
            $slugRule[] = Rule::unique('rooms', 'slug')->where('hotel_id', $hotel->id);
        }

        return $request->validate([
            'slug' => $slugRule,
            'orden' => ['nullable', 'integer', 'min:0', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'area_m2' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'reservation_url' => ['nullable', 'url', 'max:500'],
            'publicado' => ['nullable', 'boolean'],

            't' => ['nullable', 'array'],
            't.*.nombre' => ['nullable', 'string', 'max:150'],
            't.*.subtitulo' => ['nullable', 'string', 'max:200'],
            't.*.descripcion_html' => ['nullable', 'string', 'max:20000'],
            't.*.features' => ['nullable', 'array', 'max:12'],
            't.*.features.*.icon' => ['nullable', 'string', 'max:40'],
            't.*.features.*.text' => ['nullable', 'string', 'max:200'],

            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => ['file', 'image', 'mimes:jpeg,png,webp', 'max:8192'],

            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['string'],
        ], [
            'slug.regex' => 'El slug solo puede tener minúsculas, números y guiones.',
        ]);
    }

    private function saveTranslations(Room $room, array $byLocale): void
    {
        $locales = array_keys(config('roomlyz.locales'));
        foreach ($locales as $loc) {
            $tr = $byLocale[$loc] ?? [];
            $nombre = trim((string) ($tr['nombre'] ?? ''));
            // Si no hay nombre, saltamos (no creamos traducción vacía)
            if ($nombre === '') {
                RoomTranslation::where('room_id', $room->id)->where('idioma', $loc)->delete();
                continue;
            }
            RoomTranslation::updateOrCreate(
                ['room_id' => $room->id, 'idioma' => $loc],
                [
                    'nombre' => $nombre,
                    'subtitulo' => $tr['subtitulo'] ?? null,
                    'descripcion_html' => $tr['descripcion_html'] ?? null,
                    'features' => $this->cleanRoomFeatures($tr['features'] ?? null),
                ]
            );
        }
    }

    /** Limpia las características: descarta las que no tienen texto (máx 12). */
    private function cleanRoomFeatures(mixed $list): array
    {
        if (! is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $f) {
            if (! is_array($f)) {
                continue;
            }
            $text = trim((string) ($f['text'] ?? ''));
            if ($text === '') {
                continue;
            }
            $out[] = ['icon' => (string) ($f['icon'] ?? ''), 'text' => $text];
            if (count($out) >= 12) {
                break;
            }
        }
        return $out;
    }

    private function processPhotos(Room $room, Request $request): void
    {
        if (! $request->hasFile('photos')) return;

        $existing = (array) $room->photos;
        foreach ($request->file('photos') as $file) {
            if (! $file->isValid()) continue;
            $mime = $file->getMimeType();
            if (! in_array($mime, self::ALLOWED_MIMES, true)) continue;
            if ($file->getSize() > self::MAX_UPLOAD) continue;

            $ext = match ($mime) {
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => 'jpg',
            };
            $name = Str::random(16).'.'.$ext;
            $safeSlug = preg_replace('/[^a-z0-9\-]/i', '', $room->hotel->slug);
            $path = "hotels/{$safeSlug}/rooms/{$room->slug}/{$name}";
            Storage::disk('public')->putFileAs(dirname($path), $file, basename($path));
            $existing[] = '/storage/'.$path;
        }
        $room->update(['photos' => array_values(array_unique($existing))]);
    }

    private function removeRequestedPhotos(Room $room, Request $request): void
    {
        $toRemove = $request->input('remove_photos', []);
        if (empty($toRemove)) return;
        $existing = (array) $room->photos;
        $keep = array_values(array_diff($existing, $toRemove));
        foreach ($toRemove as $url) {
            $this->deleteLocalPhoto($url);
        }
        $room->update(['photos' => $keep]);
    }

    private function deleteLocalPhoto(string $url): void
    {
        if (! str_starts_with($url, '/storage/')) return;
        $path = substr($url, strlen('/storage/'));
        Storage::disk('public')->delete($path);
    }
}
