<?php

use App\Http\Controllers\Hotel\AnalyticsController;
use App\Http\Controllers\Hotel\AnalyticsExportController;
use App\Http\Controllers\Hotel\Auth\LoginController;
use App\Http\Controllers\Hotel\BillingController;
use App\Http\Controllers\Hotel\DashboardController;
use App\Http\Controllers\Hotel\HotelContentController;
use App\Http\Controllers\Hotel\InvoiceController;
use App\Http\Controllers\Hotel\RecoveryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Panel Routes — panel.roomlyz.com (portal del cliente del hotel)
|--------------------------------------------------------------------------
|
| Cada hotel tiene su propio usuario (hotel_owner / hotel_staff) con acceso
| restringido al contenido de SU hotel únicamente. El middleware hotel.auth
| inyecta el hotel del usuario en $request->attributes para que los controllers
| no tengan que volver a resolverlo.
|
*/

Route::domain('panel.'.config('roomlyz.base_domain'))->group(function () {

    // Auth (sin middleware)
    Route::get('/login', [LoginController::class, 'show'])->name('hotel.login');
    Route::post('/login', [LoginController::class, 'login'])->name('hotel.login.attempt');
    Route::post('/logout', [LoginController::class, 'logout'])->name('hotel.logout');

    // Zona protegida
    Route::middleware('hotel.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('hotel.dashboard');

        // Editor de contenidos del propio hotel
        Route::get('/contenidos', [HotelContentController::class, 'index'])->name('hotel.contents.index');
        Route::get('/contenidos/configurar', [HotelContentController::class, 'setup'])->name('hotel.contents.setup');
        Route::post('/contenidos/configurar', [HotelContentController::class, 'setupSave'])->name('hotel.contents.setup.save');
        Route::get('/contenidos/{idioma}', [HotelContentController::class, 'edit'])->name('hotel.contents.edit')->where('idioma', '[a-z]{2}');
        Route::put('/contenidos/{idioma}', [HotelContentController::class, 'update'])->name('hotel.contents.update')->where('idioma', '[a-z]{2}');
        Route::post('/contenidos/{idioma}/imagenes', [HotelContentController::class, 'uploadImage'])->name('hotel.contents.images.upload')->where('idioma', '[a-z]{2}');
        Route::delete('/contenidos/{idioma}/imagenes', [HotelContentController::class, 'deleteImage'])->name('hotel.contents.images.delete')->where('idioma', '[a-z]{2}');

        // Billing (Stripe)
        Route::get('/suscripcion', [BillingController::class, 'index'])->name('hotel.billing.index');
        Route::post('/suscripcion/checkout', [BillingController::class, 'checkout'])->name('hotel.billing.checkout');
        Route::post('/suscripcion/portal', [BillingController::class, 'portal'])->name('hotel.billing.portal');

        // Recuperar dominio (oferta única, solo si recovery_offer_enabled)
        Route::get('/recuperar-dominio', [RecoveryController::class, 'show'])->name('hotel.recovery.show');
        Route::post('/recuperar-dominio/checkout', [RecoveryController::class, 'checkout'])->name('hotel.recovery.checkout');

        // Facturas
        Route::get('/facturas', [InvoiceController::class, 'index'])->name('hotel.invoices.index');
        Route::get('/facturas/{invoice}/descargar', [InvoiceController::class, 'download'])->name('hotel.invoices.download');

        // Roomlyz Stats — dashboard del propio hotel
        Route::get('/estadisticas', [AnalyticsController::class, 'index'])->name('hotel.analytics.index');
        Route::get('/estadisticas/export', AnalyticsExportController::class)->name('hotel.analytics.export');
    });
});
