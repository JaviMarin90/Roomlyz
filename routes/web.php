<?php

use App\Http\Controllers\Marketing\LandingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (roomlyz.com / www.roomlyz.com)
|--------------------------------------------------------------------------
|
| Landing pública del SaaS. Las rutas de superadmin y portal cliente se
| registran en grupos por dominio aparte.
|
*/

// Landing pública (roomlyz.com / www.roomlyz.com)
Route::domain(config('roomlyz.base_domain'))->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('home');
    Route::get('/privacidad', [LandingController::class, 'privacy'])->name('privacy');
    Route::get('/terminos', [LandingController::class, 'terms'])->name('terms');
});

Route::domain('www.'.config('roomlyz.base_domain'))->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('home.www');
    Route::get('/privacidad', [LandingController::class, 'privacy'])->name('privacy.www');
    Route::get('/terminos', [LandingController::class, 'terms'])->name('terms.www');
});
