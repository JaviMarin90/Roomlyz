<?php

use App\Http\Controllers\Public\PublicSiteController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes — Webs públicas de hoteles
|--------------------------------------------------------------------------
|
| Estos hosts viven en el dominio del propio hotel (no en roomlyz.com).
| Un único hotel por dominio raíz — sin subdominios basic./premium./etc.
|
| Ej:
|   acquazzurraholidays.com       → Acquazzurra
|   www.acquazzurraholidays.com   → Acquazzurra (normaliza www. → apex)
|
| El TenantMiddleware resuelve el hotel y decide qué plan renderizar
| en base a hotel.plan_activo.
|
| Como las rutas web.php están restringidas a roomlyz.com (Route::domain),
| cualquier otro host cae aquí.
|
*/

Route::middleware(['tenant', 'track.pageview'])->group(function () {
    // Raíz: muestra el plan por defecto que decide TenantMiddleware
    // (plan_activo del hotel, o 'premium' si está en trial — efecto ancla en outreach)
    Route::get('/', [PublicSiteController::class, 'index'])->name('tenant.home');

    // Preview forzado: el hotel puede comparar las dos versiones de su web
    Route::get('/basico', [PublicSiteController::class, 'previewBasic'])->name('tenant.basic');
    Route::get('/premium', [PublicSiteController::class, 'previewPremium'])->name('tenant.premium');
});

// Endpoint de tracking de clics (recibe sendBeacon desde el JS del tenant).
// Pasa por TenantMiddleware para resolver el hotel pero NO por track.pageview
// (no queremos contar el POST como visita).
Route::middleware('tenant')->post('/track', TrackController::class)->name('tenant.track');
