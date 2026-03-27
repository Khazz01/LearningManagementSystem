<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\SMTPsettings;
use Config;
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
        //
        if (\Schema::hasTable('s_m_t_psettings')) {
            $smtpSettings = SMTPsettings::first();

            if ($smtpSettings) {
                $data = [
                    'driver' => $smtpSettings->mailer,
                    'host' => $smtpSettings->host,
                    'port' => $smtpSettings->port,
                    'username' => $smtpSettings->username,
                    'password' => $smtpSettings->password,
                    'encryption' => $smtpSettings->encryption,
                    'from' => [
                        'address' => $smtpSettings->from_address,
                        'name' => 'EasyLMS',
                        ]
                    ];
                
                Config::set('mail', $data);
            }
            
        }
    }
}
