<?php

use App\Http\Controllers\Marketing\LandingController;
use App\Http\Controllers\Marketing\PageController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — roomlyz.com / www.roomlyz.com
|--------------------------------------------------------------------------
|
| Home: una sola ruta {locale} que matchea cualquier idioma con regex where.
| Slugs traducidos: cada uno es un path único (es/precios, it/prezzi, de/preise…),
| así no hay colisión y cada uno tiene su name por locale (pricing.es, pricing.it…).
|
| El apex (roomlyz.com) ya redirige a www en Nginx — no necesita rutas Laravel.
*/

$locales = array_keys(config('roomlyz.locales'));
$defaultLocale = config('roomlyz.default_locale', 'es');
$i18n = config('routes-i18n');
$wwwDomain = 'www.'.config('roomlyz.base_domain');
$localesRegex = implode('|', $locales);

Route::domain($wwwDomain)->group(function () use ($locales, $i18n, $defaultLocale, $localesRegex) {

    Route::get('/', fn () => redirect('/'.$defaultLocale.'/', 301));
    Route::get('/health', fn () => response()->json(['status' => 'ok']));

    // Endpoint de tracking para la propia roomlyz.com (clics enviados con sendBeacon)
    Route::post('/track', TrackController::class)->name('marketing.track');

    // Envío del formulario de contacto (no localizado, redirige al contacto del locale)
    Route::post('contact/send', [PageController::class, 'sendContact'])->name('contact.send');

    // Home (5 idiomas en una sola ruta) — con tracking de pageviews
    Route::middleware('track.pageview')->group(function () use ($localesRegex, $locales, $i18n, $defaultLocale) {

    Route::get('{locale}', [LandingController::class, 'home'])
        ->where('locale', $localesRegex)
        ->name('home');

    // Slugs traducidos: cada locale × cada page = ruta única
    foreach ($locales as $locale) {
        foreach ($i18n as $routeName => $translations) {
            if ($routeName === 'home') {
                continue;
            }
            $slug = $translations[$locale] ?? null;
            if (! $slug) {
                continue;
            }

            $action = match ($routeName) {
                'for_hotels'      => [PageController::class, 'forHotels'],
                'for_bnb'         => [PageController::class, 'forBnb'],
                'for_agritourism' => [PageController::class, 'forAgritourism'],
                'pricing'         => [PageController::class, 'pricing'],
                'advantages'      => [PageController::class, 'advantages'],
                'contact'         => [PageController::class, 'contact'],
                'privacy'         => [PageController::class, 'privacy'],
                'terms'           => [PageController::class, 'terms'],
                'cookies'         => [PageController::class, 'cookies'],
                default           => null,
            };

            if ($action) {
                Route::get($locale.'/'.$slug, $action)->name($routeName.'.'.$locale);
            }
        }
    }
    }); // fin track.pageview group
});
