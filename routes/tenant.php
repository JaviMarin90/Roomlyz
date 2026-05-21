<?php

use App\Http\Controllers\Public\PublicSiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Tenant Routes — Webs públicas de hoteles
|--------------------------------------------------------------------------
|
| Estos hosts viven en el dominio del propio hotel (no en roomlyz.com):
|   basic.{dominio-hotel}     → plan basic
|   standard.{dominio-hotel}  → plan standard
|   premium.{dominio-hotel}   → plan premium
|
| El TenantMiddleware detecta plan + dominio desde el Host y resuelve
| el Hotel correspondiente.
|
| Como las rutas web.php están restringidas a roomlyz.com (Route::domain),
| cualquier otro host cae aquí.
|
*/

Route::middleware('tenant')->group(function () {
    Route::get('/', [PublicSiteController::class, 'index'])->name('tenant.home');
});
