<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Schedule (Fase 1: vacío. Se añaden en Fases posteriores cuando existan los
| commands roomlyz:audit-log-purge y roomlyz:demos-expire)
|--------------------------------------------------------------------------
*/
