<?php

use App\Http\Controllers\Public\PublicLegalController;
use App\Http\Controllers\Public\PublicSiteController;
use App\Http\Controllers\TrackController;
use App\Support\TenantUrl;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes — Webs públicas de hoteles (multi-idioma SEO friendly)
|--------------------------------------------------------------------------
|
| Estructura de URLs:
|   /                         → premium en idioma DEFAULT del hotel
|   /basico                   → basic en idioma DEFAULT del hotel
|   /{locale}                 → premium en ese idioma  (ej: /en, /it, /fr)
|   /{locale}/basico          → basic en ese idioma   (ej: /en/basico)
|
| El locale del path se valida contra los idiomas habilitados del hotel.
| Si no está habilitado, 404.
|
| Locales soportados: es, it, fr, de, en, nl, pt.
| El idioma POR DEFECTO del hotel (idioma_default) va SIN prefijo en la URL.
| Si se pide /{default}/ (p. ej. /it cuando el default es italiano), redirigimos
| 301 a / (evita duplicados). Los demás idiomas usan su prefijo: /es, /en, ...
| La redirección la decide el controlador (depende del idioma_default del hotel).
|
*/

$localesRegex = 'es|it|fr|de|en|nl|pt';

Route::middleware('tenant')->group(function () use ($localesRegex) {

    // SEO: robots.txt y sitemap.xml dinamicos por tenant (sin track.pageview - no son visitas).
    Route::get('/robots.txt', [\App\Http\Controllers\Public\PublicSeoController::class, 'robots'])->name('tenant.robots');
    Route::get('/sitemap.xml', [\App\Http\Controllers\Public\PublicSeoController::class, 'sitemap'])->name('tenant.sitemap');

    // Ya no hay web básica: las URLs antiguas (/basic y /basico, con o sin idioma)
    // hacen 301 a la home (la web única). Así no se pierden enlaces ni SEO.
    Route::get('/{basicslug}', function (\Illuminate\Http\Request $r) {
        $hotel = $r->attributes->get('hotel');
        return redirect(\App\Support\TenantUrl::premium($hotel, $hotel->idioma_default ?? 'es'), 301);
    })->where('basicslug', 'basic|basico');
    Route::get('/{locale}/{basicslug}', function (\Illuminate\Http\Request $r, string $locale) {
        $hotel = $r->attributes->get('hotel');
        return redirect(\App\Support\TenantUrl::premium($hotel, $hotel->idioma_default ?? 'es'), 301);
    })->where(['locale' => $localesRegex, 'basicslug' => 'basic|basico']);

    Route::middleware('track.pageview')->group(function () use ($localesRegex) {
        // Home (web única) en el idioma por defecto del hotel.
        Route::get('/', [PublicSiteController::class, 'index'])->name('tenant.home');

        // Con prefijo idioma
        Route::get('/{locale}', [PublicSiteController::class, 'indexLocale'])
            ->where('locale', $localesRegex)
            ->name('tenant.home.locale');
    });

    // Página de contacto (premium) — slug traducido por idioma (contacto|contact|contatti|kontakt)
    $contactRegex = implode('|', array_unique(array_values(TenantUrl::CONTACT_SLUGS)));

    Route::middleware('track.pageview')->group(function () use ($localesRegex, $contactRegex) {
        Route::get('/{contact}', [PublicSiteController::class, 'contact'])
            ->where('contact', $contactRegex)->name('tenant.contact');
        Route::get('/{locale}/{contact}', [PublicSiteController::class, 'contactLocale'])
            ->where(['locale' => $localesRegex, 'contact' => $contactRegex])->name('tenant.contact.locale');
    });

    // Envío del formulario de contacto (POST, no cuenta como pageview).
    // throttle: máx 6 envíos por minuto y por IP (anti-spam además del honeypot).
    Route::post('/{contact}', [PublicSiteController::class, 'contactSubmit'])
        ->middleware('throttle:6,1')
        ->where('contact', $contactRegex)->name('tenant.contact.submit');
    Route::post('/{locale}/{contact}', [PublicSiteController::class, 'contactSubmitLocale'])
        ->middleware('throttle:6,1')
        ->where(['locale' => $localesRegex, 'contact' => $contactRegex])->name('tenant.contact.submit.locale');

    // Página "La casa" (premium) — slug traducido por idioma. Incluye la descripción,
    // las habitaciones (resumen) y la galería. La antigua /habitaciones ya no existe.
    // Incluimos los slugs antiguos: si entra uno, el controlador hace 301 al nuevo.
    $laCasaRegex = implode('|', array_unique(array_merge(
        array_values(TenantUrl::LA_CASA_SLUGS),
        array_values(TenantUrl::LA_CASA_SLUGS_LEGACY),
    )));

    Route::middleware('track.pageview')->group(function () use ($localesRegex, $laCasaRegex) {
        Route::get('/{lacasa}', [PublicSiteController::class, 'laCasaPage'])
            ->where('lacasa', $laCasaRegex)->name('tenant.lacasa');
        Route::get('/{locale}/{lacasa}', [PublicSiteController::class, 'laCasaPageLocale'])
            ->where(['locale' => $localesRegex, 'lacasa' => $laCasaRegex])->name('tenant.lacasa.locale');
    });

    // Página "Restauración" (premium) — slug traducido por idioma. Solo si está activa.
    $restRegex = implode('|', array_unique(array_values(TenantUrl::RESTAURACION_SLUGS)));

    Route::middleware('track.pageview')->group(function () use ($localesRegex, $restRegex) {
        Route::get('/{rest}', [PublicSiteController::class, 'restauracionPage'])
            ->where('rest', $restRegex)->name('tenant.restauracion');
        Route::get('/{locale}/{rest}', [PublicSiteController::class, 'restauracionPageLocale'])
            ->where(['locale' => $localesRegex, 'rest' => $restRegex])->name('tenant.restauracion.locale');
    });

    // Páginas legales (aviso legal, privacidad, cookies).
    // Ahora cuelgan de la RAÍZ: /aviso-legal/, /privacidad/, /cookies/.
    // Las rutas antiguas /legal/{doc} hacen 301 hacia las nuevas para no perder enlaces.
    $docRegex = 'aviso-legal|privacidad|cookies';

    // NUEVAS rutas en raíz (las definitivas).
    Route::get('/{doc}', [PublicLegalController::class, 'show'])
        ->where('doc', $docRegex)->name('tenant.legal');
    Route::get('/{locale}/{doc}', [PublicLegalController::class, 'showLocale'])
        ->where(['locale' => $localesRegex, 'doc' => $docRegex])->name('tenant.legal.locale');

    // REDIRECT 301 de las URLs antiguas /legal/{doc} (compatibilidad SEO).
    Route::get('/legal/{doc}', function (\Illuminate\Http\Request $r, string $doc) use ($docRegex) {
        abort_unless(preg_match('#^('.$docRegex.')$#', $doc), 404);
        $hotel = $r->attributes->get('hotel');
        $locale = $hotel->idioma_default ?? 'es';
        return redirect(\App\Support\TenantUrl::legal($hotel, $locale, $doc), 301);
    })->where('doc', $docRegex);
    Route::get('/{locale}/legal/{doc}', function (\Illuminate\Http\Request $r, string $locale, string $doc) use ($docRegex) {
        abort_unless(preg_match('#^('.$docRegex.')$#', $doc), 404);
        $hotel = $r->attributes->get('hotel');
        return redirect(\App\Support\TenantUrl::legal($hotel, $locale, $doc), 301);
    })->where(['locale' => $localesRegex, 'doc' => $docRegex]);

    // Endpoint de tracking de clics (POST). Ruta neutra a propósito: los
    // bloqueadores de anuncios filtran rutas con "track/analytics/collect", por
    // eso usamos /rlz-c (si no, los clics no llegan y no se cuentan).
    Route::post('/rlz-c', TrackController::class)->name('tenant.track');
});
