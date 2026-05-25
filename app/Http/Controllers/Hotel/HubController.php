<?php

namespace App\Http\Controllers\Hotel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * Páginas "hub" que agrupan la configuración del hotel en pocas secciones
 * para que el propietario no se pierda. Cada hub es una página con tarjetas
 * que llevan a los editores ya existentes.
 *
 * Decisión de diseño (Javi · 2026-05): el sidebar pasa de 12 entradas a
 * 4 entradas grandes (Dashboard / Mi web / Suscripción / Cuenta) — todas
 * las subpáginas se acceden vía estos hubs.
 */
class HubController extends Controller
{
    public function miWeb(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        return view('hotel.hubs.mi-web', [
            'user' => $user,
            'hotel' => $hotel,
        ]);
    }

    public function cuenta(Request $request)
    {
        $user = $request->user('hotel');
        $hotel = $user->hotel;

        $unread = \App\Models\UserNotification::where('user_id', $user->id)
            ->whereNull('read_at')->count();

        return view('hotel.hubs.cuenta', [
            'user' => $user,
            'hotel' => $hotel,
            'unread' => $unread,
        ]);
    }
}
