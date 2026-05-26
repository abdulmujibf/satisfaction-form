<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->applyMailSettingsFromDb();
    }

    private function applyMailSettingsFromDb(): void
    {
        try {
            $map = [
                'mail_mailer'       => ['mail.default', 'mail.mailer'],
                'mail_host'         => 'mail.mailers.smtp.host',
                'mail_port'         => 'mail.mailers.smtp.port',
                'mail_scheme'       => 'mail.mailers.smtp.scheme',
                'mail_username'     => 'mail.mailers.smtp.username',
                'mail_password'     => 'mail.mailers.smtp.password',
                'mail_from_address' => 'mail.from.address',
                'mail_from_name'    => 'mail.from.name',
            ];

            foreach ($map as $dbKey => $configKey) {
                $value = Setting::get($dbKey);
                if ($value !== null && $value !== '') {
                    foreach ((array) $configKey as $key) {
                        config([$key => $value]);
                    }
                }
            }
        } catch (\Throwable) {
            // DB belum tersedia (saat migrate pertama kali)
        }
    }
}
