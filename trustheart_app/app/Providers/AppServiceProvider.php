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

        // Active UI theme (admin-switchable) for every blade layout.
        \Illuminate\Support\Facades\View::share('lcTheme', \App\Http\Controllers\Admin\ThemeController::active());

        // Split-webroot safety: if .env requests the reverb broadcaster but no Reverb
        // server is configured (typical cPanel install), fall back to the log driver so
        // broadcast events (chat/presence) can never fatal on a missing connection.
        if (config('broadcasting.default') === 'reverb' && ! env('REVERB_HOST') && ! env('REVERB_SERVER_HOST')) {
            config(['broadcasting.default' => 'log']);
        }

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
                return \Illuminate\Cache\RateLimiting\Limit::perMinute(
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
     * Pre-install mode: before install.lock exists, the database-backed
     * session/cache defaults and a missing APP_KEY would 500 every request —
     * including the /install wizard itself. Until storage/app/install.lock
     * exists, force self-contained runtime settings so the installer can boot
     * on a virgin server and RETRY after a failure without losing its session
     * state (a constant key keeps cookies decryptable across retries). The
     * installer writes the real .env + APP_KEY at finish; those take over from
     * the first post-lock request. (The bootstrap key protects nothing — there
     * is no user data yet — it only keeps cookie encryption functional.)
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

        // NOTE: pre-install mode stays active until install.lock exists — even
        // when .env already holds a real APP_KEY (e.g. a failed install retry).
        // The constant key keeps session cookies decryptable across retries,
        // and finish() replaces it with the real key before locking.
        config([
            // aes-256-cbc requires a key of EXACTLY 32 bytes — pad precisely.
            'app.key' => 'base64:'.base64_encode(str_pad('trustheart-pre-install', 32, '#')),
            'app.debug' => true,
            'session.driver' => 'file',
            'cache.default' => 'array',
            'queue.default' => 'sync',
            'mail.default' => 'array',
            'broadcasting.default' => 'null',
        ]);
    }
}
