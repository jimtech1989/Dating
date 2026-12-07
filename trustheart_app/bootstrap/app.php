<?php

/*
|--------------------------------------------------------------------------
| TrustHeart (LoveConnect) - Application Bootstrap
|--------------------------------------------------------------------------
|
| Laravel 11 streamlined bootstrap. The application lives above the webroot
| (split-install for cPanel); public_html/index.php points here.
|
*/

use App\Http\Middleware\BlockExploitProbes;
use App\Http\Middleware\EnsureInstalled;
use App\Http\Middleware\EnsureTwoFactorPassed;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\InputSanitizer;
use App\Http\Middleware\Localization;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\TrackLoginDevice;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Durable deployment path helpers (shared dir outside the deploy tree).
require __DIR__.'/deploy_paths.php';

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust the hosting provider's load-balancer / Cloudflare proxies.
        $middleware->trustProxies(at: '*');

        // Hardening stack — first line of defence on every request.
        $middleware->prepend(BlockExploitProbes::class);
        $middleware->prepend(SecurityHeaders::class);
        $middleware->append(InputSanitizer::class);

        $middleware->web(append: [
            ResolveTenant::class,
            Localization::class,
            TrackLoginDevice::class,
        ]);

        $middleware->alias([
            'installed' => EnsureInstalled::class,
            'admin' => EnsureUserIsAdmin::class,
            '2fa.confirm' => EnsureTwoFactorPassed::class,
            'sensitive' => \Illuminate\Routing\Middleware\ThrottleRequests::class.':sensitive',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport([
            \App\Services\Payment\Exceptions\GatewayException::class,
        ]);
    })->create();

// ---------------------------------------------------------------------------
// Split-install: the webroot is ../public_html (sibling of the app root).
// Without this, public_path() points at trustheart_app/public — a directory
// that does not exist in the cPanel layout — breaking the installer's
// layout check and any public_path()-based asset resolution.
// ---------------------------------------------------------------------------
$splitWebroot = dirname(__DIR__).'/public_html';
if (is_dir($splitWebroot)) {
    $app->usePublicPath($splitWebroot);
}

// Durable storage/ + .env live in the shared directory outside the deployment
// tree when it exists, so git redeploys cannot wipe logs, sessions, uploads,
// install.lock or the installer-written configuration.
if (trustheart_storage_root() !== $app->storagePath()) {
    $app->useStoragePath(trustheart_storage_root());
}
$app->useEnvironmentPath(dirname(trustheart_env_path()));

// NOTE: pre-install runtime overrides (no .env / no APP_KEY yet) live in
// AppServiceProvider::applyPreInstallOverrides() — config() is not bound yet
// at this point in the bootstrap (artisan package:discover proved it).

return $app;
