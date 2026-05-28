<?php

namespace App\Support;

use App\Models\Hotel;

/**
 * Genera las URLs del tenant según idioma + plan.
 *
 * Estructura:
 *   premium default:  https://dominio.com/
 *   premium otro:     https://dominio.com/{locale}/
 *   basic default:    https://dominio.com/basico
 *   basic otro:       https://dominio.com/{locale}/basico
 *
 * El idioma default del hotel NO lleva prefijo (mejor SEO, evita duplicados).
 */
class TenantUrl
{
    public static function premium(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';

        if ($locale === $default) {
            return $base.'/';
        }
        return $base.'/'.$locale.'/';
    }

    public static function basic(Hotel $hotel, string $locale): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';

        if ($locale === $default) {
            return $base.'/basico';
        }
        return $base.'/'.$locale.'/basico';
    }

    /**
     * URL del plan actual en otro idioma (para el lang switcher).
     */
    public static function forPlanLocale(Hotel $hotel, string $plan, string $locale): string
    {
        return $plan === 'basic' ? self::basic($hotel, $locale) : self::premium($hotel, $locale);
    }

    /**
     * URL de una página legal (aviso-legal | privacidad | cookies) en el idioma dado.
     */
    public static function legal(Hotel $hotel, string $locale, string $doc): string
    {
        $base = self::base($hotel);
        $default = $hotel->idioma_default ?? 'es';

        return $locale === $default
            ? $base.'/legal/'.$doc
            : $base.'/'.$locale.'/legal/'.$doc;
    }

    /**
     * Base https://dominio (sin slash final).
     */
    public static function base(Hotel $hotel): string
    {
        $domain = $hotel->dominio_custom ?: $hotel->dominio_demo;
        return 'https://'.$domain;
    }
}
