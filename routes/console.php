<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Programar backup semanal - cada domingo a las 2:00 AM
Schedule::command('backup:weekly')
    ->weekly()
    ->sundays()
    ->at('02:00')
    ->timezone('America/Asuncion')
    ->withoutOverlapping()
    ->runInBackground();
