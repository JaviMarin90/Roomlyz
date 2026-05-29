<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\DomainPublishedMail;
use App\Models\Hotel;
use App\Models\User;
use App\Services\AuditService;
use App\Services\HotelPublisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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

        // Notificamos al propietario que su web esta oficialmente online.
        $owner = User::where('hotel_id', $hotel->id)
            ->where('rol', 'hotel_owner')
            ->first(['email', 'idioma_panel']);
        $to = $owner?->email ?: $hotel->email_contacto;
        if ($to) {
            try {
                Mail::to($to)
                    ->locale($owner?->idioma_panel ?: ($hotel->idioma_default ?? 'es'))
                    ->send(new DomainPublishedMail($hotel, $result->domain));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('flash_success',
            'Hotel publicado correctamente en https://'.$result->domain.'.'
        );
    }
}
