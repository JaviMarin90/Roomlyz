<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\DraftService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Editor de habitaciones para el propietario (panel cliente).
 * Cambios via drafts → requieren aprobación admin.
 */
class ClientRoomController extends Controller
{
    public function __construct(private DraftService $drafts)
    {
    }

    public function index(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $hotel->load(['rooms.translations']);

        $pendingCount = \App\Models\ContentDraft::where('hotel_id', $hotel->id)
            ->where('subject_type', 'room')
            ->where('status', 'pending')
            ->count();

        return view('hotel.rooms.index', [
            'hotel' => $hotel,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function create(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $room = new Room([
            'hotel_id' => $hotel->id,
            'orden' => (int) ($hotel->rooms()->max('orden') ?? 0) + 10,
            'publicado' => true,
        ]);
        return view('hotel.rooms.edit', [
            'hotel' => $hotel,
            'room' => $room,
            'translations' => collect(),
            'enabled' => $this->enabledLocales($hotel),
            'isNew' => true,
        ]);
    }

    public function edit(Request $request, Room $room)
    {
        $hotel = $request->user('hotel')->hotel;
        if ($room->hotel_id !== $hotel->id) abort(404);
        $room->load('translations');
        return view('hotel.rooms.edit', [
            'hotel' => $hotel,
            'room' => $room,
            'translations' => $room->translations->keyBy('idioma'),
            'enabled' => $this->enabledLocales($hotel),
            'isNew' => false,
        ]);
    }

    public function store(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $user = $request->user('hotel');
        $data = $this->validatePayload($request, $hotel, null);

        $payload = $this->buildPayload($data);

        $draft = $this->drafts->proposeRoom($hotel, null, $payload, $user);

        return redirect()->route('hotel.rooms.index')
            ->with('flash_success', $draft ? 'Tu nueva habitación se ha enviado para aprobación.' : 'No detectamos cambios.');
    }

    public function update(Request $request, Room $room)
    {
        $hotel = $request->user('hotel')->hotel;
        $user = $request->user('hotel');
        if ($room->hotel_id !== $hotel->id) abort(404);

        $data = $this->validatePayload($request, $hotel, $room);
        $payload = $this->buildPayload($data);

        $draft = $this->drafts->proposeRoom($hotel, $room, $payload, $user);

        return redirect()->route('hotel.rooms.index')
            ->with('flash_success', $draft ? 'Tus cambios se han enviado para aprobación.' : 'No detectamos cambios.');
    }

    private function enabledLocales($hotel): array
    {
        return is_array($hotel->languages_enabled) && ! empty($hotel->languages_enabled)
            ? $hotel->languages_enabled
            : [$hotel->idioma_default ?? 'es'];
    }

    private function validatePayload(Request $request, $hotel, ?Room $room): array
    {
        $enabled = $this->enabledLocales($hotel);
        $slugRule = ['required', 'string', 'min:2', 'max:80', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'];
        if ($room) {
            $slugRule[] = Rule::unique('rooms', 'slug')->where('hotel_id', $hotel->id)->ignore($room->id);
        } else {
            $slugRule[] = Rule::unique('rooms', 'slug')->where('hotel_id', $hotel->id);
        }
        $rules = [
            'slug' => $slugRule,
            'orden' => ['nullable', 'integer', 'min:0', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:50'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:50'],
            'area_m2' => ['nullable', 'integer', 'min:0', 'max:10000'],
        ];
        foreach ($enabled as $loc) {
            $rules["t.$loc.nombre"] = ['nullable', 'string', 'max:150'];
            $rules["t.$loc.subtitulo"] = ['nullable', 'string', 'max:200'];
            $rules["t.$loc.descripcion_html"] = ['nullable', 'string', 'max:20000'];
        }
        return $request->validate($rules);
    }

    private function buildPayload(array $data): array
    {
        return [
            'slug' => $data['slug'],
            'orden' => $data['orden'] ?? 10,
            'capacity' => $data['capacity'] ?? null,
            'beds' => $data['beds'] ?? null,
            'bathrooms' => $data['bathrooms'] ?? null,
            'area_m2' => $data['area_m2'] ?? null,
            'publicado' => true,
            '_translations' => $data['t'] ?? [],
        ];
    }
}
