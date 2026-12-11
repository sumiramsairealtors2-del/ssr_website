<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
   
public function boot(): void
{
    if (Schema::hasTable('settings')) {

        $settings = Cache::remember(
            'site_settings',
            3600,
            function () {
                return Setting::first();
            }
        );

        View::share('siteSettings', $settings);

        // Apply SMTP configuration dynamically
        if ($settings) {

            config([
                'mail.mailers.smtp.host' =>
                    $settings->smtp_host,

                'mail.mailers.smtp.port' =>
                    $settings->smtp_port,

                'mail.mailers.smtp.scheme' =>
                    $settings->smtp_encryption,

                'mail.mailers.smtp.username' =>
                    $settings->smtp_username,

                'mail.mailers.smtp.password' =>
                    $settings->smtp_password,

                'mail.from.address' =>
                    $settings->mail_from_address
                    ?: config('mail.from.address'),

                'mail.from.name' =>
                    $settings->mail_from_name
                    ?: config('mail.from.name'),
            ]);
        }
    }
}

}
