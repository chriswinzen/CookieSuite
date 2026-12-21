<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Create a backup daily at 01:00
Schedule::command('backup:run')
    ->dailyAt('01:00')
    ->withoutOverlapping();

// Delete old backups daily at 01:15
Schedule::command('backup:clean')
    ->dailyAt('01:15')
    ->withoutOverlapping();
