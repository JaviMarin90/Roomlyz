<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\HotelContent;
use App\Services\DraftService;
use Illuminate\Http\Request;

class ClientRestaurantController extends Controller
{
    public function __construct(private DraftService $drafts)
    {
    }

    public function edit(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $content = HotelContent::where(['hotel_id' => $hotel->id, 'plan' => 'premium', 'idioma' => $hotel->idioma_default ?? 'es'])->first();
        $rest = $content?->restaurant_info ?? [];
        if (is_string($rest)) $rest = json_decode($rest, true) ?: [];

        return view('hotel.restaurant.edit', [
            'hotel' => $hotel,
            'rest' => $rest,
        ]);
    }

    public function update(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $user = $request->user('hotel');

        $data = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'name' => ['nullable', 'string', 'max:150'],
            'description_html' => ['nullable', 'string', 'max:10000'],
            'schedule' => ['nullable', 'string', 'max:300'],
            'services' => ['nullable', 'array'],
            'services.*' => ['nullable', 'string', 'max:60'],
            'photo' => ['nullable', 'url', 'max:500'],
        ]);

        $info = [
            'enabled' => (bool) ($data['enabled'] ?? false),
            'name' => $data['name'] ?? null,
            'description_html' => $data['description_html'] ?? null,
            'schedule' => $data['schedule'] ?? null,
            'services' => array_values(array_filter($data['services'] ?? [])),
            'photo' => $data['photo'] ?? null,
        ];

        $draft = $this->drafts->proposeRestaurant($hotel, $info, $user);

        return redirect()->route('hotel.restaurant.edit')
            ->with('flash_success', $draft ? 'Cambios enviados para aprobación.' : 'No detectamos cambios.');
    }
}
