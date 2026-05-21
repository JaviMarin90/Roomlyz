<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Garantiza que el usuario está autenticado en el guard "admin" y que tiene 2FA activo.
     * Sin IP whitelist (Javi prefiere 2FA obligatorio en su lugar).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return redirect()->route('admin.login');
        }

        if (! $admin->activo) {
            Auth::guard('admin')->logout();

            return redirect()->route('admin.login')
                ->withErrors(['email' => __('roomlyz.account_disabled')]);
        }

        // 2FA OBLIGATORIO para el superadmin
        if (! $admin->two_factor_enabled) {
            return redirect()->route('admin.two_factor.setup');
        }

        // Si la sesión no ha completado el challenge 2FA en este login, exigirlo
        if (! $request->session()->get('admin.two_factor_passed')) {
            return redirect()->route('admin.two_factor.challenge');
        }

        return $next($request);
    }
}
