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

    // REDIRECT 301 desde el slug antiguo /basico al nuevo /basic (compat SEO).
    Route::get('/basico', function (\Illuminate\Http\Request $r) {
        $hotel = $r->attributes->get('hotel');
        return redirect(\App\Support\TenantUrl::basic($hotel, $hotel->idioma_default ?? 'es'), 301);
    });
    Route::get('/{locale}/basico', function (\Illuminate\Http\Request $r, string $locale) {
        $hotel = $r->attributes->get('hotel');
        return redirect(\App\Support\TenantUrl::basic($hotel, $locale), 301);
    })->where('locale', $localesRegex);

    Route::middleware('track.pageview')->group(function () use ($localesRegex) {
        // Default (idioma del hotel)
        Route::get('/', [PublicSiteController::class, 'index'])->name('tenant.home');
        Route::get('/basic', [PublicSiteController::class, 'previewBasic'])->name('tenant.basic');

        // Con prefijo idioma
        Route::get('/{locale}', [PublicSiteController::class, 'indexLocale'])
            ->where('locale', $localesRegex)
            ->name('tenant.home.locale');

        Route::get('/{locale}/basic', [PublicSiteController::class, 'basicLocale'])
            ->where('locale', $localesRegex)
            ->name('tenant.basic.locale');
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
    $laCasaRegex = implode('|', array_unique(array_values(TenantUrl::LA_CASA_SLUGS)));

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

    // Endpoint de tracking (POST, no se cuenta como pageview)
    Route::post('/track', TrackController::class)->name('tenant.track');

    // ── PREVIEW PREMIUM /premium/* (solo hoteles con plan Basic) ──
    // Permite a un cliente Basic visualizar como se veria su web si pasara a Premium,
    // sin contratar todavia. El middleware 'premium.preview' aborta 404 si el hotel
    // NO es basic. Las paginas montan exactamente la misma vista premium pero
    // con un banner sticky arriba (preview-banner.blade) que se activa porque el
    // request lleva el attribute 'preview_premium' = true.
    //
    // robots.txt bloquea /premium para que Google no indexe el preview.
    Route::prefix('premium')->middleware('premium.preview')->group(function () use ($localesRegex, $contactRegex, $laCasaRegex, $restRegex) {
        Route::middleware('track.pageview')->group(function () use ($localesRegex, $contactRegex, $laCasaRegex, $restRegex) {
            // Home y home con prefijo de idioma
            Route::get('/', [PublicSiteController::class, 'index'])->name('tenant.preview.home');
            Route::get('/{locale}', [PublicSiteController::class, 'indexLocale'])
                ->where('locale', $localesRegex)->name('tenant.preview.home.locale');

            // Contacto
            Route::get('/{contact}', [PublicSiteController::class, 'contact'])
                ->where('contact', $contactRegex)->name('tenant.preview.contact');
            Route::get('/{locale}/{contact}', [PublicSiteController::class, 'contactLocale'])
                ->where(['locale' => $localesRegex, 'contact' => $contactRegex])->name('tenant.preview.contact.locale');

            // La casa
            Route::get('/{lacasa}', [PublicSiteController::class, 'laCasaPage'])
                ->where('lacasa', $laCasaRegex)->name('tenant.preview.lacasa');
            Route::get('/{locale}/{lacasa}', [PublicSiteController::class, 'laCasaPageLocale'])
                ->where(['locale' => $localesRegex, 'lacasa' => $laCasaRegex])->name('tenant.preview.lacasa.locale');

            // Restauracion
            Route::get('/{rest}', [PublicSiteController::class, 'restauracionPage'])
                ->where('rest', $restRegex)->name('tenant.preview.restauracion');
            Route::get('/{locale}/{rest}', [PublicSiteController::class, 'restauracionPageLocale'])
                ->where(['locale' => $localesRegex, 'rest' => $restRegex])->name('tenant.preview.restauracion.locale');
        });
    });
});
