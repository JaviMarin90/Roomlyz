<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Garantiza que:
     *   - El usuario está autenticado en el guard "admin"
     *   - Está activo
     *   - Tiene 2FA activada
     *   - Ha pasado el challenge 2FA en esta sesión (flag admin.two_factor_passed)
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
                ->withErrors(['email' => __('admin.login_error_disabled')]);
        }

        // 2FA OBLIGATORIO
        if (! $admin->two_factor_enabled || ! $admin->two_factor_secret) {
            return redirect()->route('admin.2fa.setup');
        }

        // Si esta sesión aún no ha pasado el challenge 2FA, exigirlo.
        // Excepción: dispositivo de confianza (marcó «Recuérdame») con cookie válida
        // ligada al remember_token → saltamos el 2FA mientras dure (15 días).
        if (! $request->session()->get('admin.two_factor_passed')) {
            $trust = (string) $request->cookie('admin_tfa_trust');
            $token = (string) $admin->getRememberToken();
            if ($trust !== '' && $token !== '' && hash_equals($token, $trust)) {
                $request->session()->put('admin.two_factor_passed', true);
            } else {
                return redirect()->route('admin.2fa.challenge');
            }
        }

        return $next($request);
    }
}
