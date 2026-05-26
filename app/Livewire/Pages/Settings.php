<?php

namespace App\Livewire\Pages;

use App\Mail\TestMail;
use App\Models\EmailLog;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class Settings extends Component
{
    // SMTP fields
    public string $mailMailer = 'smtp';
    public string $mailHost = '';
    public string $mailPort = '587';
    public string $mailScheme = '';
    public string $mailUsername = '';
    public string $mailPassword = '';
    public string $mailFromAddress = '';
    public string $mailFromName = '';

    // Scheduler
    public bool   $scheduleEnabled   = false;
    public string $scheduleFrequency = 'weekly';  // daily | weekly | monthly
    public string $scheduleWeekDay   = '1';        // 0=Minggu … 6=Sabtu (weekly)
    public string $scheduleMonthDay  = '1';        // 1–28 (monthly)
    public string $scheduleTime      = '09:00';

    // Test email
    #[Validate('required|email')]
    public string $testEmailTo = '';

    public ?string $saveStatus = null;   // 'success' | 'error'
    public ?string $testStatus = null;   // 'success' | 'error'
    public string $testMessage = '';

    public function mount(): void
    {
        $this->mailMailer      = Setting::get('mail_mailer', config('mail.default', 'smtp'));
        $this->mailHost        = Setting::get('mail_host', config('mail.mailers.smtp.host', ''));
        $this->mailPort        = Setting::get('mail_port', config('mail.mailers.smtp.port', '587'));
        $this->mailScheme      = Setting::get('mail_scheme', config('mail.mailers.smtp.scheme')) ?? '';
        $this->mailUsername    = Setting::get('mail_username', '');
        $this->mailPassword    = Setting::get('mail_password', '');
        $this->mailFromAddress = Setting::get('mail_from_address', config('mail.from.address', ''));
        $this->mailFromName    = Setting::get('mail_from_name', config('mail.from.name', ''));

        $this->scheduleEnabled   = filter_var(
            Setting::get('schedule_invites_enabled', env('SURVEY_INVITE_SCHEDULE_ENABLED', false)),
            FILTER_VALIDATE_BOOLEAN,
        );
        $this->scheduleFrequency = Setting::get('schedule_frequency', 'weekly') ?: 'weekly';
        $this->scheduleWeekDay   = (string) Setting::get('schedule_week_day', '1');
        $this->scheduleMonthDay  = (string) Setting::get('schedule_month_day', '1');
        $this->scheduleTime      = Setting::get('schedule_time', '09:00') ?: '09:00';
    }

    public function save(): void
    {
        $this->saveStatus = null;

        try {
            Setting::setMany([
                'mail_mailer'              => $this->mailMailer,
                'mail_host'                => $this->mailHost,
                'mail_port'                => $this->mailPort,
                'mail_scheme'              => $this->mailScheme,
                'mail_username'            => $this->mailUsername,
                'mail_password'            => $this->mailPassword,
                'mail_from_address'        => $this->mailFromAddress,
                'mail_from_name'           => $this->mailFromName,
                'schedule_invites_enabled' => $this->scheduleEnabled ? '1' : '0',
                'schedule_frequency'       => $this->scheduleFrequency,
                'schedule_week_day'        => $this->scheduleWeekDay,
                'schedule_month_day'       => $this->scheduleMonthDay,
                'schedule_time'            => $this->scheduleTime,
            ]);

            // Apply to runtime config immediately
            config([
                'mail.default'                => $this->mailMailer,
                'mail.mailer'                 => $this->mailMailer,
                'mail.mailers.smtp.host'      => $this->mailHost,
                'mail.mailers.smtp.port'      => $this->mailPort,
                'mail.mailers.smtp.scheme'    => $this->mailScheme ?: null,
                'mail.mailers.smtp.username'  => $this->mailUsername,
                'mail.mailers.smtp.password'  => $this->mailPassword,
                'mail.from.address'           => $this->mailFromAddress,
                'mail.from.name'              => $this->mailFromName,
            ]);

            // Purge cached mailer so next send uses fresh config
            Mail::purge($this->mailMailer);

            $this->saveStatus = 'success';
        } catch (\Throwable) {
            $this->saveStatus = 'error';
        }
    }

    public function sendTestEmail(): void
    {
        $this->validate(['testEmailTo' => 'required|email']);

        $this->testStatus  = null;
        $this->testMessage = '';

        try {
            // Apply current form values to runtime config before sending
            config([
                'mail.default'                => $this->mailMailer,
                'mail.mailer'                 => $this->mailMailer,
                'mail.mailers.smtp.host'      => $this->mailHost,
                'mail.mailers.smtp.port'      => $this->mailPort,
                'mail.mailers.smtp.scheme'    => $this->mailScheme ?: null,
                'mail.mailers.smtp.username'  => $this->mailUsername,
                'mail.mailers.smtp.password'  => $this->mailPassword,
                'mail.from.address'           => $this->mailFromAddress,
                'mail.from.name'              => $this->mailFromName,
            ]);

            Mail::purge($this->mailMailer);

            Mail::mailer($this->mailMailer)
                ->to($this->testEmailTo)
                ->send(new TestMail());

            EmailLog::create([
                'recipient_email' => $this->testEmailTo,
                'type'            => EmailLog::TYPE_TEST,
                'status'          => EmailLog::STATUS_SENT,
                'triggered_by'    => EmailLog::TRIGGERED_TEST,
            ]);

            $this->testStatus  = 'success';
            $this->testMessage = "Email berhasil dikirim ke {$this->testEmailTo}.";
        } catch (\Throwable $e) {
            EmailLog::create([
                'recipient_email' => $this->testEmailTo,
                'type'            => EmailLog::TYPE_TEST,
                'status'          => EmailLog::STATUS_FAILED,
                'error'           => $e->getMessage(),
                'triggered_by'    => EmailLog::TRIGGERED_TEST,
            ]);

            $this->testStatus  = 'error';
            $this->testMessage = $e->getMessage();
        }
    }

    #[Layout('layouts.app', ['title' => 'Pengaturan', 'activeBar' => 'settings'])]
    public function render()
    {
        return view('livewire.pages.settings');
    }
}
