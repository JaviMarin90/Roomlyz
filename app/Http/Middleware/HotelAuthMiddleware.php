<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class HotelAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('hotel')->user();

        if (! $user) {
            return redirect()->route('hotel.login');
        }

        if (! $user->activo) {
            Auth::guard('hotel')->logout();

            return redirect()->route('hotel.login')
                ->withErrors(['email' => __('roomlyz.account_disabled')]);
        }

        // El usuario debe tener un hotel asociado. Si no lo tiene (BD inconsistente),
        // cerramos sesión y mandamos a login con error claro.
        $hotel = $user->hotel;
        if (! $hotel) {
            Auth::guard('hotel')->logout();

            return redirect()->route('hotel.login')
                ->withErrors(['email' => 'Tu cuenta no tiene hotel asociado. Contacta con el administrador.']);
        }

        // Forzar acceso solo al hotel del usuario logueado
        $request->attributes->set('hotel', $hotel);

        return $next($request);
    }
}
