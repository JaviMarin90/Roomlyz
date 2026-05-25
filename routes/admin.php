<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AnalyticsExportController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\TwoFactorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HotelContentController;
use App\Http\Controllers\Admin\HotelController;
use App\Http\Controllers\Admin\HotelPublishController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes — app.roomlyz.com
|--------------------------------------------------------------------------
| Panel superadmin. Solo Javier puede entrar. 2FA obligatorio en cada login.
|
*/

Route::domain('app.'.config('roomlyz.base_domain'))->group(function () {

    // Stripe webhook (público, validado por firma HMAC; sin CSRF — excluido en bootstrap/app.php)
    Route::post('/webhooks/stripe', StripeWebhookController::class)->name('webhooks.stripe');

    // Auth (sin middleware admin)
    Route::get('/login', [LoginController::class, 'show'])->name('admin.login');
    Route::post('/login', [LoginController::class, 'login'])->name('admin.login.attempt');
    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');

    // 2FA (requiere estar autenticado pero NO requiere haber pasado 2FA todavía)
    Route::middleware('auth:admin')->group(function () {
        Route::get('/2fa/setup', [TwoFactorController::class, 'showSetup'])->name('admin.2fa.setup');
        Route::post('/2fa/setup', [TwoFactorController::class, 'activate'])->name('admin.2fa.activate');
        Route::get('/2fa/challenge', [TwoFactorController::class, 'showChallenge'])->name('admin.2fa.challenge');
        Route::post('/2fa/challenge', [TwoFactorController::class, 'verifyChallenge'])->name('admin.2fa.verify');
    });

    // Zona protegida (requiere login + 2FA pasada en esta sesión)
    Route::middleware('superadmin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Hoteles (CRUD)
        Route::get('/hoteles', [HotelController::class, 'index'])->name('admin.hotels.index');
        Route::get('/hoteles/nuevo', [HotelController::class, 'create'])->name('admin.hotels.create');
        Route::post('/hoteles', [HotelController::class, 'store'])->name('admin.hotels.store');
        Route::get('/hoteles/{hotel}', [HotelController::class, 'edit'])->name('admin.hotels.edit');
        Route::put('/hoteles/{hotel}', [HotelController::class, 'update'])->name('admin.hotels.update');
        Route::delete('/hoteles/{hotel}', [HotelController::class, 'destroy'])->name('admin.hotels.destroy');

        // Editor de contenidos (por hotel × plan × idioma)
        Route::get('/hoteles/{hotel}/contenidos', [HotelContentController::class, 'index'])
            ->name('admin.hotels.contents.index');
        Route::get('/hoteles/{hotel}/contenidos/{plan}/{idioma}', [HotelContentController::class, 'edit'])
            ->name('admin.hotels.contents.edit');
        Route::put('/hoteles/{hotel}/contenidos/{plan}/{idioma}', [HotelContentController::class, 'update'])
            ->name('admin.hotels.contents.update');
        Route::post('/hoteles/{hotel}/contenidos/{plan}/{idioma}/imagenes', [HotelContentController::class, 'uploadImage'])
            ->name('admin.hotels.contents.images.upload');
        Route::delete('/hoteles/{hotel}/contenidos/{plan}/{idioma}/imagenes', [HotelContentController::class, 'deleteImage'])
            ->name('admin.hotels.contents.images.delete');
        Route::post('/hoteles/{hotel}/contenidos/{plan}/{idioma}/duplicar', [HotelContentController::class, 'duplicateLocale'])
            ->name('admin.hotels.contents.duplicate');

        // Publicación (Nginx + Certbot)
        Route::post('/hoteles/{hotel}/publicar', [HotelPublishController::class, 'publish'])
            ->name('admin.hotels.publish');

        // Ajustes globales del SaaS (Analytics + Booking AID + futuros)
        Route::get('/ajustes', [SettingsController::class, 'edit'])->name('admin.settings.edit');
        Route::put('/ajustes', [SettingsController::class, 'update'])->name('admin.settings.update');

        // Roomlyz Stats — dashboard global y por hotel
        Route::get('/estadisticas', [AnalyticsController::class, 'index'])->name('admin.analytics.index');
        Route::get('/estadisticas/hoteles/{hotel}', [AnalyticsController::class, 'showHotel'])->name('admin.analytics.hotel');
        Route::get('/estadisticas/export', AnalyticsExportController::class)->name('admin.analytics.export');

        // Audit log
        Route::get('/auditoria', [AuditLogController::class, 'index'])->name('admin.audit.index');

        // Gestión de admins
        Route::get('/admins', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/admins/nuevo', [AdminUserController::class, 'create'])->name('admin.users.create');
        Route::post('/admins', [AdminUserController::class, 'store'])->name('admin.users.store');
        Route::get('/admins/{admin}', [AdminUserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admins/{admin}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::post('/admins/{admin}/reset-2fa', [AdminUserController::class, 'reset2fa'])->name('admin.users.reset2fa');
        Route::delete('/admins/{admin}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    });
});
