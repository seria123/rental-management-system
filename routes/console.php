<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Flag overdue rent and notify tenants/managers about due or overdue rent.
Schedule::command('rent:check-overdue')->dailyAt('00:30')->withoutOverlapping();
