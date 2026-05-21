<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Services\AuditService;
use App\Services\HotelPublisher;
use Illuminate\Http\Request;

class HotelPublishController extends Controller
{
    public function __construct(private HotelPublisher $publisher)
    {
    }

    public function publish(Request $request, Hotel $hotel)
    {
        // Confirmación explícita: el slug se debe escribir tal cual.
        $request->validate([
            'confirmation' => ['required', 'string', 'in:'.$hotel->slug],
        ], [
            'confirmation.in' => 'Para publicar, escribe el slug del hotel para confirmar.',
        ]);

        $result = $this->publisher->publish($hotel);

        if (! $result->ok) {
            AuditService::log(
                accion: 'hotel.publish.fail',
                hotelId: $hotel->id,
                datosNuevos: ['error' => $result->message],
            );

            return back()->withErrors(['publish' => $result->message]);
        }

        // Si estaba en demo, pasa a activo
        if ($hotel->estado === 'demo') {
            $hotel->update(['estado' => 'activo']);
        }

        AuditService::log(
            accion: 'hotel.publish',
            hotelId: $hotel->id,
            datosNuevos: ['domain' => $result->domain],
        );

        return back()->with('flash_success',
            'Hotel publicado correctamente en https://basic.'.$result->domain.', '
            .'https://standard.'.$result->domain.' y https://premium.'.$result->domain.'.'
        );
    }
}
