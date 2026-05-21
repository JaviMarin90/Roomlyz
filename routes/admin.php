<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\TwoFactorController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes — app.roomlyz.com
|--------------------------------------------------------------------------
| Panel superadmin. Solo Javier puede entrar. 2FA obligatorio en cada login.
|
*/

Route::domain('app.'.config('roomlyz.base_domain'))->group(function () {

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
    });
});
