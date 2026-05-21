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

        // Forzar acceso solo al hotel del usuario logueado
        $request->attributes->set('hotel', $user->hotel);

        return $next($request);
    }
}
