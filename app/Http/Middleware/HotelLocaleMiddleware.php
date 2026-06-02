<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Aplica el idioma del panel cliente según users.idioma_panel.
 * Soporta es/en/it/fr/de/nl/pt.
 */
class HotelLocaleMiddleware
{
    private const SUPPORTED = ['es', 'en', 'it', 'fr', 'de', 'nl', 'pt'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('hotel');
        if ($user) {
            // Idioma elegido por el cliente o, si no ha elegido, el del hotel.
            $locale = $user->panelLocale();
            if (in_array($locale, self::SUPPORTED, true)) {
                app()->setLocale($locale);
            }
        }
        return $next($request);
    }
}
