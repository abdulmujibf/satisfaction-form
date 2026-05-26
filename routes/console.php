<?php

use App\Models\Setting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

$scheduleEnabled   = false;
$scheduleFrequency = 'weekly';
$scheduleWeekDay   = 1;
$scheduleMonthDay  = 1;
$scheduleTime      = '09:00';

try {
    $scheduleEnabled   = filter_var(
        Setting::get('schedule_invites_enabled', env('SURVEY_INVITE_SCHEDULE_ENABLED', false)),
        FILTER_VALIDATE_BOOLEAN,
    );
    $scheduleFrequency = Setting::get('schedule_frequency', 'weekly') ?: 'weekly';
    $scheduleWeekDay   = (int) Setting::get('schedule_week_day', 1);
    $scheduleMonthDay  = (int) Setting::get('schedule_month_day', 1);
    $scheduleTime      = Setting::get('schedule_time', '09:00') ?: '09:00';
} catch (\Throwable) {
    // DB belum tersedia (migrasi perdana), pakai default
}

if ($scheduleEnabled) {
    $cmd = Schedule::command('survey:queue-invitations --all')->timezone('Asia/Jakarta');

    match ($scheduleFrequency) {
        'daily'   => $cmd->dailyAt($scheduleTime),
        'monthly' => $cmd->monthlyOn($scheduleMonthDay, $scheduleTime),
        default   => $cmd->weeklyOn($scheduleWeekDay, $scheduleTime),  // weekly
    };
}
