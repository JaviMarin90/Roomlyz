<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\AmenityCategory;
use App\Services\DraftService;
use Illuminate\Http\Request;

class ClientAmenityController extends Controller
{
    public function __construct(private DraftService $drafts)
    {
    }

    public function edit(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;

        $allAmenities = Amenity::with('translations')->where('activo', true)->get();
        $allCategories = AmenityCategory::with('translations')->orderBy('orden')->get();
        $hotelAmenities = $hotel->amenities()->pluck('amenities.id')->toArray();

        return view('hotel.amenities.edit', [
            'hotel' => $hotel,
            'categories' => $allCategories,
            'amenitiesByCategory' => $allAmenities->groupBy('category'),
            'selected' => array_flip($hotelAmenities),
            'locale' => $hotel->idioma_default ?? 'es',
        ]);
    }

    public function update(Request $request)
    {
        $hotel = $request->user('hotel')->hotel;
        $user = $request->user('hotel');

        $data = $request->validate([
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['integer', 'exists:amenities,id'],
        ]);

        $draft = $this->drafts->proposeAmenities($hotel, $data['amenities'] ?? [], $user);

        return redirect()->route('hotel.amenities.edit')
            ->with('flash_success', $draft ? 'Cambios enviados para aprobación.' : 'No detectamos cambios.');
    }
}
