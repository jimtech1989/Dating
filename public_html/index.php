<?php

/*
|---------------------------------------------------------------------------
| TrustHeart (LoveConnect) — Split-Install Front Controller
|---------------------------------------------------------------------------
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
| Dependencies, storage and .env are resolved via bootstrap/deploy_paths.php:
| a durable trustheart_shared/ directory outside the deployment tree wins over
| in-tree copies, so git redeploys cannot wipe the installation. While the
| app is not yet installed and vendor/ is missing anywhere, the controller
| self-provisions it from the CI-built release archive.
|
*/

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ---------------------------------------------------------------------------
// Pre-flight: Laravel 12 needs PHP 8.2+. A syntax-level fatal on an older PHP
// can never reach the boot diagnostics, so gate it here with a readable page.
// ---------------------------------------------------------------------------
if (version_compare(PHP_VERSION, '8.2', '<')) {
    http_response_code(500);
    $bootError = new \RuntimeException(
        'PHP 8.2+ is required — this server runs PHP '.PHP_VERSION.'.'."\n"
        .'Set the PHP version for this domain to 8.2+ in hPanel/cPanel '
        .'(PHP Configuration / MultiPHP Manager) and reload this page.'
    );
    require __DIR__.'/install-check.php';
    exit(1);
}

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
// Durable deployment paths (shared directory outside the deploy tree) —
// required before anything touches vendor/, storage/ or .env.
// ---------------------------------------------------------------------------
require TRUSTHEART_BASE_PATH.'/bootstrap/deploy_paths.php';

$installLock = trustheart_install_lock();

// ---------------------------------------------------------------------------
// Maintenance mode
// ---------------------------------------------------------------------------
if (file_exists($maintenance = trustheart_storage_root().'/framework/maintenance.php')) {
    require $maintenance;
}

// ---------------------------------------------------------------------------
// Composer autoloader (in-tree first — shipped in the repo — shared fallback)
// ---------------------------------------------------------------------------
$autoload = trustheart_vendor_autoload();

if ($autoload === null && ! file_exists($installLock) && php_sapi_name() !== 'cli') {
    // Pre-install self-heal: pull the CI-built production vendor/ archive into
    // the durable shared directory (survives every future redeploy).
    $provisionStatus = trustheart_try_self_provision();
    $autoload = trustheart_vendor_autoload();
} else {
    $provisionStatus = '';
}

if ($autoload === null) {
    // Dependencies are not installed yet — render a self-diagnosing check page
    // (plain PHP, no framework) so the layout/requirements can be verified
    // before `composer install` has ever run. See docs/DEPLOYMENT_CPANEL.md.
    require __DIR__.'/install-check.php';
    exit(1);
}

trustheart_load_autoloader();

// ---------------------------------------------------------------------------
// Bootstrap Laravel and handle the request
// ---------------------------------------------------------------------------
try {
    /** @var Application $app */
    $app = require_once TRUSTHEART_BASE_PATH.'/bootstrap/app.php';

    $app->handleRequest(Request::capture());
} catch (\Throwable $bootError) {
    // While the installer has not finished, surface the failure with full
    // diagnostics (remote debugging without SSH). After install: generic 500.
    if (! file_exists($installLock)) {
        require __DIR__.'/install-check.php';
        exit(1);
    }

    error_log('LoveConnect boot failure: '.$bootError->getMessage()
        .' @ '.$bootError->getFile().':'.$bootError->getLine());
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Server error. Details in storage/logs/laravel.log\n";
    exit(1);
}
