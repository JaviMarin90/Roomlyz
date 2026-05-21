<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resuelve y aplica el locale en este orden:
 *   1. Si la ruta tiene parámetro {locale} en su path → ese
 *   2. Cookie 'roomlyz_locale'
 *   3. Hotel default (cuando viene de un tenant)
 *   4. Accept-Language del navegador
 *   5. Default del config (es)
 *
 * También fija el currentRouteName en attributes para que el layout pueda
 * generar hreflang automáticamente.
 */
class LocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $available = array_keys(config('roomlyz.locales'));
        $default = config('roomlyz.default_locale', 'es');
        $locale = null;

        // 1. Locale en la ruta (roomlyz.com con prefijo /es/, /it/, etc.)
        //    Detectamos por (a) parámetro de ruta {locale} o (b) primer segmento del path.
        $route = $request->route();
        if ($route && $route->hasParameter('locale')) {
            $param = $route->parameter('locale');
            if (in_array($param, $available, true)) {
                $locale = $param;
            }
        }
        if (! $locale) {
            $firstSegment = $request->segment(1);
            if ($firstSegment && in_array($firstSegment, $available, true)) {
                $locale = $firstSegment;
            }
        }

        // 2. Query string ?lang= (mecanismo de los templates de hotel)
        if (! $locale && $request->has('lang')) {
            $param = $request->get('lang');
            if (in_array($param, $available, true)) {
                $locale = $param;
                cookie()->queue(cookie('roomlyz_locale', $locale, 60 * 24 * 365));
            }
        }

        // 3. Cookie
        if (! $locale && $request->cookie('roomlyz_locale')) {
            $cookieLocale = $request->cookie('roomlyz_locale');
            if (in_array($cookieLocale, $available, true)) {
                $locale = $cookieLocale;
            }
        }

        // 4. Hotel (tenant)
        if (! $locale && $request->attributes->has('hotel')) {
            $hotel = $request->attributes->get('hotel');
            if (in_array($hotel->idioma_default, $available, true)) {
                $locale = $hotel->idioma_default;
            }
        }

        // 5. Accept-Language
        if (! $locale) {
            $browser = $request->getPreferredLanguage($available);
            if ($browser) {
                $locale = $browser;
            }
        }

        // 6. Default
        if (! $locale) {
            $locale = $default;
        }

        app()->setLocale($locale);
        $request->attributes->set('locale', $locale);

        return $next($request);
    }
}
