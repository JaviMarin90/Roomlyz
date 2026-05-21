<?php

use App\Http\Controllers\Marketing\LandingController;
use App\Http\Controllers\Marketing\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — roomlyz.com / www.roomlyz.com
|--------------------------------------------------------------------------
|
| Las rutas están bajo prefijo {locale} y registran tantos paths como
| traducciones existan en config/routes-i18n.php.
|
| Ejemplo: registramos pricing en 5 idiomas:
|   /es/precios/, /it/prezzi/, /fr/tarifs/, /de/preise/, /en/pricing/
|
| Todas comparten el mismo controlador. El name de la ruta es único
| (ej. "pricing.es", "pricing.it") para generar URLs canónicas y hreflang.
|
*/

$publicDomains = [
    config('roomlyz.base_domain'),                   // roomlyz.com
    'www.'.config('roomlyz.base_domain'),            // www.roomlyz.com
];

$locales = array_keys(config('roomlyz.locales'));
$defaultLocale = config('roomlyz.default_locale', 'es');
$i18n = config('routes-i18n');

foreach ($publicDomains as $domain) {
    Route::domain($domain)->group(function () use ($locales, $i18n, $defaultLocale) {

        // Raíz sin locale → 301 al locale por defecto
        Route::get('/', function () use ($defaultLocale) {
            return redirect('/'.$defaultLocale.'/', 301);
        });

        // Health check
        Route::get('/health', fn () => response()->json(['status' => 'ok']));

        // Por cada idioma, registrar todas las páginas
        foreach ($locales as $locale) {
            Route::prefix('{locale}')
                ->where(['locale' => $locale])
                ->group(function () use ($locale, $i18n) {

                    // Home
                    Route::get('/', [LandingController::class, 'home'])
                        ->name('home.'.$locale);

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
                            default           => null,
                        };

                        if ($action) {
                            Route::get($slug, $action)->name($routeName.'.'.$locale);
                        }
                    }
                });
        }
    });
}
