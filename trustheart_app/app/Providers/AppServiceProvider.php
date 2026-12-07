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
        // Sensitive-surface rate limiters (config/security.php → DB overrides later).
        $limiters = [
            'login' => 'login',
            'register' => 'register',
            'reset' => 'password_reset',
            'otp' => 'otp',
            'checkout' => 'checkout',
            'messages' => 'messages',
            'search' => 'search',
            'api' => 'api',
        ];

        foreach ($limiters as $name => $key) {
            \Illuminate\Support\Facades\RateLimiter::for($name, function (\Illuminate\Http\Request $request) use ($key) {
                return \Illuminate\Support\Facades\RateLimiter::perMinute(
                    (int) config('security.rate_limits.'.$key, 10)
                );
            });
        }

        // Force HTTPS links when running behind the cPanel SSL terminator.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
