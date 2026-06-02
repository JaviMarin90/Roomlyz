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

// Prune mensual de eventos crudos > 365 días (retención de 1 año).
// Los daily_stats agregados se mantienen indefinidamente.
Schedule::command('analytics:prune --days=365')
    ->monthlyOn(1, '04:00')
    ->withoutOverlapping()
    ->onOneServer();

// Worker de traducciones OpenAI — cada 2 minutos, hasta 5 jobs por tanda
Schedule::command('translate:process --limit=5')
    ->everyTwoMinutes()
    ->withoutOverlapping(10)
    ->onOneServer()
    ->runInBackground();

// Marca como "suspendido" hoteles cuyo trial de 14 días ha vencido.
Schedule::command('trial:expire')
    ->dailyAt('02:30')
    ->withoutOverlapping()
    ->onOneServer();

// Email recordatorio 3 días antes de que termine el trial.
Schedule::command('trial:reminder')
    ->dailyAt('09:00')
    ->withoutOverlapping()
    ->onOneServer();

// Notificaciones admin: avisa de demos que expiran en 1 día (sin convertir)
// y purga las notificaciones leídas de más de 7 días.
Schedule::command('admin:notifications-scan')
    ->dailyAt('08:00')
    ->withoutOverlapping()
    ->onOneServer();
