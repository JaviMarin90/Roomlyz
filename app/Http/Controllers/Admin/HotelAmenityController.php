<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Models\AmenityCategory;
use App\Models\Hotel;
use App\Services\AuditService;
use Illuminate\Http\Request;

class HotelAmenityController extends Controller
{
    public function edit(Hotel $hotel)
    {
        $allAmenities = Amenity::with('translations')->where('activo', true)->get();
        $allCategories = AmenityCategory::with('translations')->orderBy('orden')->get();
        $hotelAmenities = $hotel->amenities()->pluck('amenities.id')->toArray();

        return view('admin.hotels.amenities.edit', [
            'hotel' => $hotel,
            'categories' => $allCategories,
            'amenitiesByCategory' => $allAmenities->groupBy('category'),
            'selected' => array_flip($hotelAmenities),
            'locale' => $hotel->idioma_default ?? 'es',
        ]);
    }

    public function update(Request $request, Hotel $hotel)
    {
        $data = $request->validate([
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['integer', 'exists:amenities,id'],
        ]);

        $ids = $data['amenities'] ?? [];

        // Crear sync data manteniendo orden de los amenities
        $allAmenities = Amenity::whereIn('id', $ids)->orderBy('category')->orderBy('orden')->get();
        $sync = [];
        $i = 10;
        foreach ($allAmenities as $a) {
            $sync[$a->id] = ['disponible' => true, 'orden' => $i];
            $i += 10;
        }
        $hotel->amenities()->sync($sync);

        AuditService::log('hotel.amenities.update', $hotel->id, datosNuevos: ['count' => count($ids)]);

        return redirect()->route('admin.hotels.amenities.edit', $hotel)
            ->with('flash_success', count($ids).' amenities seleccionados.');
    }
}
