<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('survey:queue-invitations --all')
    ->weeklyOn(1, '9:00')
    ->timezone('Asia/Jakarta')
    ->when(fn () => config('survey.schedule_invites'));
