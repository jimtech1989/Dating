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

// ---------------------------------------------------------------------------
// Pre-install mode: with no .env, the database-backed session/cache defaults
// and the missing APP_KEY would 500 every request — including the /install
// wizard itself. Until storage/app/install.lock exists, force self-contained
// runtime settings so the installer can boot on a virgin server. The
// installer writes the real .env + APP_KEY at finish; those take over from
// the next request. (This bootstrap key protects nothing — there is no user
// data yet — it only keeps cookie encryption functional during setup.)
// ---------------------------------------------------------------------------
$installLock = config('trustheart.install.lock_file') ?: dirname(__DIR__).'/storage/app/install.lock';
if (config('app.env') !== 'testing'
    && ! file_exists($installLock)
    && (! is_file(dirname(__DIR__).'/.env') || ! config('app.key'))) {
    config([
        'app.key' => config('app.key') ?: 'base64:'.base64_encode('trustheart-pre-install-bootstrap-2026'),
        'app.debug' => true,
        'session.driver' => 'file',
        'cache.default' => 'array',
        'queue.default' => 'sync',
        'mail.default' => 'array',
        'broadcasting.default' => 'null',
    ]);
}

return $app;
