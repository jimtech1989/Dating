<?php

namespace App\Providers;

use App\Services\Ai\AiManager;
use App\Services\Email\EmailManager;
use App\Services\Fx\FxRateService;
use App\Services\Payment\PaymentManager;
use App\Services\Sms\SmsManager;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentManager::class);
        $this->app->singleton(AiManager::class);
        $this->app->singleton(SmsManager::class);
        $this->app->singleton(EmailManager::class);
        $this->app->singleton(FxRateService::class);

        $this->app->alias(PaymentManager::class, 'payments');
        $this->app->alias(AiManager::class, 'ai');
        $this->app->alias(SmsManager::class, 'sms');
        $this->app->alias(EmailManager::class, 'mail-providers');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS links when running behind the cPanel SSL terminator.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
