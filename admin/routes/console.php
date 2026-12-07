<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('members:deactivate-expired')
    ->dailyAt('00:05')
    ->timezone('Asia/Kolkata');

Schedule::command('members:generate-monthly-rent')
    ->monthlyOn(1, '00:10')
    ->timezone('Asia/Kolkata');
