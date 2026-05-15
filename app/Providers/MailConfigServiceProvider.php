<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class MailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        try {
            $settings = app(\App\Services\SettingsService::class);
            
            if ($settings->get('mail_host')) {
                config([
                    'mail.mailers.smtp.host' => $settings->get('mail_host'),
                    'mail.mailers.smtp.port' => $settings->get('mail_port', 587),
                    'mail.mailers.smtp.encryption' => $settings->get('mail_encryption', 'tls'),
                    'mail.mailers.smtp.username' => $settings->get('mail_username'),
                    'mail.mailers.smtp.password' => $settings->get('mail_password'),
                    'mail.default' => $settings->get('mail_mailer', config('mail.default')),
                    'mail.from.address' => $settings->get('mail_from_address'),
                    'mail.from.name' => $settings->get('mail_from_name', config('app.name')),
                ]);
            }
        } catch (\Exception $e) {
            // Silently fail to avoid breaking migrations or cache clearing
        }
    }
}
