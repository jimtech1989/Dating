<?php

/*
|--------------------------------------------------------------------------
| TrustHeart (LoveConnect) — Split-Install Front Controller
|--------------------------------------------------------------------------
|
| This file lives inside public_html/ on cPanel shared hosting. The Laravel
| application itself lives ABOVE the webroot in ../trustheart_app/ so that
| app/, .env, vendor/ and storage/ are never web-accessible.
|
|   cpanel-home/
|   ├── public_html/        <- you are here (webroot)
|   │   ├── index.php       <- this file
|   │   ├── .htaccess
|   │   ├── css/ js/ images/
|   └── trustheart_app/     <- Laravel app (NOT web-accessible)
|       ├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/
|       └── .env
|
| A hardened full-install fallback (app at docroot) is also supported: if
| ../trustheart_app/bootstrap is missing, the controller falls back to the
| parent of this directory being the application root.
|
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ---------------------------------------------------------------------------
// Resolve the application base path (split-install first, full-install fallback)
// ---------------------------------------------------------------------------
$trustheartBase = dirname(__DIR__).'/trustheart_app';

if (! is_dir($trustheartBase.DIRECTORY_SEPARATOR.'bootstrap')) {
    // Full-install mode: the Laravel app root is one level above public_html,
    // or, when this file is served from <app>/public, the app root itself.
    $trustheartBase = is_dir(dirname(__DIR__).'/bootstrap') ? dirname(__DIR__) : __DIR__.'/..';
}

define('TRUSTHEART_BASE_PATH', realpath($trustheartBase) ?: $trustheartBase);

// ---------------------------------------------------------------------------
// Maintenance mode
// ---------------------------------------------------------------------------
if (file_exists($maintenance = TRUSTHEART_BASE_PATH.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// ---------------------------------------------------------------------------
// Composer autoloader (outside the webroot in split-install mode)
// ---------------------------------------------------------------------------
if (! file_exists($autoload = TRUSTHEART_BASE_PATH.'/vendor/autoload.php')) {
    // Dependencies are not installed yet — render a self-diagnosing check page
    // (plain PHP, no framework) so the layout/requirements can be verified
    // before `composer install` has ever run. See docs/DEPLOYMENT_CPANEL.md.
    require __DIR__.'/install-check.php';
    exit(1);
}

require $autoload;

// ---------------------------------------------------------------------------
// Bootstrap Laravel and handle the request
// ---------------------------------------------------------------------------
/** @var Application $app */
$app = require_once TRUSTHEART_BASE_PATH.'/bootstrap/app.php';

$app->handleRequest(Request::capture());
