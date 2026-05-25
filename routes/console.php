<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Schedule
|--------------------------------------------------------------------------
*/

// Agregación diaria de analytics — corre cada noche a las 03:15
Schedule::command('analytics:aggregate')
    ->dailyAt('03:15')
    ->withoutOverlapping()
    ->onOneServer()
    ->runInBackground();
