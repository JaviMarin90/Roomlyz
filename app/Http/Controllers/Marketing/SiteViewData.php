<?php

namespace App\Http\Controllers\Marketing;

use App\Models\Setting;
use App\Models\SiteConfig;
use App\Models\SiteContent;

/**
 * Datos comunes a todas las vistas de la landing roomlyz.com:
 *  - $t(clave)   helper de texto traducible (idioma activo, con fallback)
 *  - $c(clave)   helper de config no traducible
 *  - whatsapp / email de contacto, redes, idiomas...
 */
trait SiteViewData
{
    protected function siteData(string $locale): array
    {
        $t = fn (string $k) => SiteContent::text($k, $locale);
        $c = fn (string $k, $d = null) => SiteConfig::get($k, $d);

        $whatsappRaw = $c('contact.whatsapp') ?: Setting::get('home.whatsapp_number', config('roomlyz.whatsapp', ''));
        $whatsapp = preg_replace('/\D/', '', (string) $whatsappRaw);

        $email = $c('contact.email') ?: ('support@'.config('roomlyz.base_domain', 'roomlyz.com'));

        $social = array_filter([
            'instagram' => $c('social.instagram'),
            'facebook'  => $c('social.facebook'),
            'x'         => $c('social.x'),
            'tiktok'    => $c('social.tiktok'),
            'linkedin'  => $c('social.linkedin'),
        ]);

        return [
            't' => $t,
            'c' => $c,
            'locale' => $locale,
            'currentLocale' => $locale,
            'localesMeta' => config('roomlyz.locales'),
            'whatsapp' => $whatsapp,
            'contactEmail' => $email,
            'social' => $social,
        ];
    }
}
