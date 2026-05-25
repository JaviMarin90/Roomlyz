<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Aplica el idioma del panel admin a partir del usuario autenticado.
 *
 * Idiomas soportados: es (default), en, de, fr, it.
 * Persistido en admins.idioma_panel.
 */
class AdminLocaleMiddleware
{
    private const SUPPORTED = ['es', 'en', 'de', 'fr', 'it'];

    public function handle(Request $request, Closure $next): Response
    {
        $admin = $request->user('admin');
        if ($admin) {
            $locale = $admin->idioma_panel ?? 'es';
            if (in_array($locale, self::SUPPORTED, true)) {
                app()->setLocale($locale);
            }
        }

        return $next($request);
    }
}
