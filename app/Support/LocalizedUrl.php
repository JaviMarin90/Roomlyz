<?php

namespace App\Support;

/**
 * Resuelve URLs por (route name, locale) usando config/routes-i18n.php.
 *
 * Ejemplo:
 *   LocalizedUrl::to('pricing', 'es')  →  /es/precios/
 *   LocalizedUrl::to('pricing', 'it')  →  /it/prezzi/
 *   LocalizedUrl::to('home',    'de')  →  /de/
 */
class LocalizedUrl
{
    /** Devuelve el path absoluto (con leading slash y trailing slash). */
    public static function to(string $routeName, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        $available = array_keys(config('roomlyz.locales'));

        if (! in_array($locale, $available, true)) {
            $locale = config('roomlyz.default_locale', 'es');
        }

        $map = config('routes-i18n.'.$routeName);
        if (! $map) {
            return '/'.$locale.'/';
        }

        $slug = $map[$locale] ?? '';

        return '/'.$locale.($slug === '' ? '/' : '/'.$slug.'/');
    }

    /**
     * URL absoluta (con esquema y host) — pensada para canonicals y hreflang.
     */
    public static function url(string $routeName, ?string $locale = null): string
    {
        return rtrim(config('app.url'), '/').self::to($routeName, $locale);
    }

    /**
     * Devuelve un array de hreflangs (locale → url absoluta) para la página actual.
     * Útil para meter en <head>.
     */
    public static function hreflangs(string $routeName): array
    {
        $out = [];
        foreach (array_keys(config('roomlyz.locales')) as $locale) {
            $out[$locale] = self::url($routeName, $locale);
        }

        return $out;
    }

    /**
     * Slug compilado en patrón de segmento Laravel. Útil para registrar rutas.
     */
    public static function segment(string $routeName, string $locale): string
    {
        $map = config('routes-i18n.'.$routeName);

        return $map[$locale] ?? '';
    }
}
