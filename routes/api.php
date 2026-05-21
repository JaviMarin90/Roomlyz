<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Webhooks Stripe y endpoints públicos
|--------------------------------------------------------------------------
|
| Las rutas se prefijan automáticamente con /api por bootstrap/app.php.
|
*/

Route::get('/health', fn () => response()->json(['status' => 'ok']));
