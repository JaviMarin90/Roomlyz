<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocaleMiddleware
{
    /**
     * Resuelve el locale según prioridad:
     *   1. Query string ?lang=xx
     *   2. Cookie "roomlyz_locale"
     *   3. Idioma del hotel (si la request es de un tenant)
     *   4. Accept-Language del navegador
     *   5. Locale por defecto del config (it)
     */
    public function handle(Request $request, Closure $next): Response
    {
        $available = array_keys(config('roomlyz.locales'));
        $locale = null;

        // 1. Query string
        if ($request->has('lang') && in_array($request->get('lang'), $available, true)) {
            $locale = $request->get('lang');
            cookie()->queue(cookie('roomlyz_locale', $locale, 60 * 24 * 365));
        }

        // 2. Cookie
        if (! $locale && $request->cookie('roomlyz_locale')) {
            $cookieLocale = $request->cookie('roomlyz_locale');
            if (in_array($cookieLocale, $available, true)) {
                $locale = $cookieLocale;
            }
        }

        // 3. Idioma por defecto del hotel (si es tenant)
        if (! $locale && $request->attributes->has('hotel')) {
            $hotel = $request->attributes->get('hotel');
            if (in_array($hotel->idioma_default, $available, true)) {
                $locale = $hotel->idioma_default;
            }
        }

        // 4. Accept-Language
        if (! $locale) {
            $browser = $request->getPreferredLanguage($available);
            if ($browser) {
                $locale = $browser;
            }
        }

        // 5. Fallback al config
        if (! $locale) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
