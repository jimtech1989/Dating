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
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\TrackLoginDevice;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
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
