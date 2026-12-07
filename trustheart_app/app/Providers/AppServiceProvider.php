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
        $this->applyPreInstallOverrides();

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

    /**
     * Pre-install mode: with no .env, the database-backed session/cache defaults
     * and the missing APP_KEY would 500 every request — including the /install
     * wizard itself. Until storage/app/install.lock exists, force self-contained
     * runtime settings so the installer can boot on a virgin server. The
     * installer writes the real .env + APP_KEY at finish; those take over from
     * the next request. (The bootstrap key protects nothing — there is no user
     * data yet — it only keeps cookie encryption functional during setup.)
     */
    protected function applyPreInstallOverrides(): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $installLock = config('trustheart.install.lock_file') ?: base_path('storage/app/install.lock');

        if (file_exists($installLock)) {
            return;
        }

        if (is_file(trustheart_env_path()) && config('app.key')) {
            return;
        }

        config([
            // aes-256-cbc requires a key of EXACTLY 32 bytes — pad precisely.
            'app.key' => config('app.key') ?: 'base64:'.base64_encode(str_pad('trustheart-pre-install', 32, '#')),
            'app.debug' => true,
            'session.driver' => 'file',
            'cache.default' => 'array',
            'queue.default' => 'sync',
            'mail.default' => 'array',
            'broadcasting.default' => 'null',
        ]);
    }
}
