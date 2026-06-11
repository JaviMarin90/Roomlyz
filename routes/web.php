<?php

use App\Http\Controllers\Marketing\LandingController;
use App\Http\Controllers\Marketing\PageController;
use App\Http\Controllers\Marketing\SiteSeoController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — roomlyz.com / www.roomlyz.com
|--------------------------------------------------------------------------
|
| Landing comercial de Roomlyz. Una sola pagina (home) por idioma, con prefijo
| de locale (/es/, /en/, /it/...). Aparte, solo las paginas legales cuelgan de
| la raiz del idioma con slug traducido (/es/aviso-legal/, /en/privacy/, ...).
|
| El apex (roomlyz.com) redirige a www en Nginx — no necesita rutas Laravel.
*/

$locales = array_keys(config('roomlyz.locales'));
$defaultLocale = config('roomlyz.default_locale', 'es');
$i18n = config('routes-i18n');
$wwwDomain = 'www.'.config('roomlyz.base_domain');
$localesRegex = implode('|', $locales);

Route::domain($wwwDomain)->group(function () use ($locales, $i18n, $defaultLocale, $localesRegex) {

    Route::get('/', fn () => redirect('/'.$defaultLocale.'/', 301));
    Route::get('/health', fn () => response()->json(['status' => 'ok']));

    // SEO: robots.txt y sitemap.xml de roomlyz.com
    Route::get('/robots.txt', [SiteSeoController::class, 'robots'])->name('marketing.robots');
    Route::get('/sitemap.xml', [SiteSeoController::class, 'sitemap'])->name('marketing.sitemap');

    // Tracking propio de roomlyz.com (sendBeacon, sin CSRF — excluido en bootstrap).
    // Ruta neutra /rlz-c para que los bloqueadores de anuncios no la filtren.
    Route::post('/rlz-c', TrackController::class)->name('marketing.track');

    // Envio del formulario de contacto (redirige al home del locale con ?ok=1).
    // throttle: máx 6 envíos por minuto y por IP (anti-spam además del honeypot).
    Route::post('contact/send', [PageController::class, 'sendContact'])
        ->middleware('throttle:6,1')
        ->name('contact.send');

    // Home + legales (con tracking de pageviews)
    Route::middleware('track.pageview')->group(function () use ($localesRegex, $locales, $i18n) {

        Route::get('{locale}', [LandingController::class, 'home'])
            ->where('locale', $localesRegex)
            ->name('home');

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
                    'legal'   => [PageController::class, 'legalNotice'],
                    'privacy' => [PageController::class, 'privacy'],
                    'cookies' => [PageController::class, 'cookies'],
                    'terms'   => [PageController::class, 'terms'],
                    'contact' => [PageController::class, 'contactPage'],
                    default   => null,
                };

                if ($action) {
                    Route::get($locale.'/'.$slug, $action)->name($routeName.'.'.$locale);
                }
            }
        }
    });
});
