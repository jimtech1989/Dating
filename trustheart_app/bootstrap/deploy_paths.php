<?php

/*
|---------------------------------------------------------------------------
| AMOUR.COM — durable deployment path resolution (plain PHP, no framework)
|---------------------------------------------------------------------------
|
| Git-based deployments (Hostinger "Git", cPanel Git, CI sync) can wipe
| untracked files — including vendor/, storage/ and .env — on every redeploy.
| To make the installation survive redeploys, durable state lives in a
| "trustheart_shared" directory OUTSIDE the deployment tree:
|
|   <parent-of-deploy>/trustheart_shared/
|   ├── vendor/        Composer dependencies (survives redeploys)
|   ├── storage/       logs, sessions, install.lock, private media
|   └── .env           installer-written configuration + APP_KEY
|
| This file is required by public_html/index.php, trustheart_app/artisan and
| bootstrap/app.php before anything else. It resolves (and, on first install,
| provisions) that shared directory, and falls back to the canonical in-tree
| paths when no shared directory exists (local dev, CI).
|
*/

declare(strict_types=1);

if (! function_exists('trustheart_deploy_base')) {
    /** Absolute path of the Laravel app root (this file lives in <base>/bootstrap). */
    function trustheart_deploy_base(): string
    {
        return dirname(__DIR__);
    }
}

if (! function_exists('trustheart_shared_root')) {
    /**
     * Locate the durable shared directory outside the deployment tree.
     * Lookup-only: creation happens exclusively via self-provisioning or by
     * the administrator, so local dev / CI keep using the in-tree paths.
     */
    function trustheart_shared_root(): ?string
    {
        if (($_ENV['APP_ENV'] ?? getenv('APP_ENV') ?? 'production') === 'testing') {
            return null;
        }

        $base = trustheart_deploy_base();
        $candidates = [
            dirname($base).'/trustheart_shared',
            dirname($base, 2).'/trustheart_shared',
        ];

        foreach ($candidates as $dir) {
            // Never treat a directory under a webroot as "durable".
            if (strpos(str_replace('\\', '/', $dir), '/public_html/') !== false) {
                continue;
            }
            if (is_dir($dir)) {
                return $dir;
            }
        }

        return null;
    }
}

if (! function_exists('trustheart_shared_target')) {
    /**
     * Where a NEW shared directory should be provisioned (created by the
     * self-provision step). Same rules as trustheart_shared_root().
     */
    function trustheart_shared_target(): ?string
    {
        if (($_ENV['APP_ENV'] ?? getenv('APP_ENV') ?? 'production') === 'testing') {
            return null;
        }

        $base = trustheart_deploy_base();
        foreach ([dirname($base).'/trustheart_shared', dirname($base, 2).'/trustheart_shared'] as $dir) {
            if (strpos(str_replace('\\', '/', $dir), '/public_html/') !== false) {
                continue;
            }
            if (is_dir($dir)) {
                return $dir;
            }
            if (is_writable(dirname($dir))) {
                return $dir;
            }
        }

        return null;
    }
}

if (! function_exists('trustheart_vendor_autoload')) {
    /**
     * Resolve vendor/autoload.php — prefer the in-tree vendor (shipped in the
     * repo since Part 21; its classmap resolves App\ against the real app
     * root), then the durable shared copy.
     */
    function trustheart_vendor_autoload(): ?string
    {
        $shared = trustheart_shared_root();
        $candidates = array_filter([
            trustheart_deploy_base().'/vendor/autoload.php',
            $shared !== null ? $shared.'/vendor/autoload.php' : null,
        ]);

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }
}

if (! function_exists('trustheart_repair_app_autoload')) {
    /**
     * Repair a vendor autoloader that lives OUTSIDE the app root (shared-dir
     * fallback). Composer resolves the app's own namespaces (App\, Database\,
     * Tests\) relative to the vendor dir's parent, so a tree at
     * trustheart_shared/vendor looks for code at trustheart_shared/app/... —
     * which does not exist (the real code is in trustheart_app/app/...).
     * Re-point missing classmap/PSR-4 targets at the real app root. No-op for
     * a normal in-tree vendor.
     */
    function trustheart_repair_app_autoload(object $loader, string $vendorAutoloadPath): void
    {
        $realBase = rtrim(trustheart_deploy_base(), '/');
        $staleBase = rtrim(dirname(dirname($vendorAutoloadPath)), '/'); // parent of vendor/
        if ($staleBase === $realBase) {
            return;
        }
        $stalePrefix = $staleBase.'/';

        if (method_exists($loader, 'getPrefixesPsr4') && method_exists($loader, 'addPsr4')) {
            foreach ($loader->getPrefixesPsr4() as $prefix => $dirs) {
                foreach ($dirs as $dir) {
                    if (str_starts_with($dir, $stalePrefix)) {
                        $fixed = $realBase.'/'.substr($dir, strlen($stalePrefix));
                        if (is_dir($fixed)) {
                            $loader->addPsr4($prefix, $fixed);
                        }
                    }
                }
            }
        }

        if (method_exists($loader, 'getClassMap') && method_exists($loader, 'addClassMap')) {
            $fixes = [];
            foreach ($loader->getClassMap() as $class => $path) {
                if (! is_file($path) && str_starts_with($path, $stalePrefix)) {
                    $fixed = $realBase.'/'.substr($path, strlen($stalePrefix));
                    if (is_file($fixed)) {
                        $fixes[$class] = $fixed;
                    }
                }
            }
            if ($fixes !== []) {
                $loader->addClassMap($fixes);
            }
        }
    }
}

if (! function_exists('trustheart_load_autoloader')) {
    /**
     * Require the best available vendor autoloader, repair it when it lives
     * in the shared dir, and return the loaded path (null = none found).
     */
    function trustheart_load_autoloader(?string $fallback = null): ?string
    {
        $path = trustheart_vendor_autoload() ?? $fallback;
        if ($path === null || ! is_file($path)) {
            return null;
        }

        $loader = require_once $path;
        if (is_object($loader)) {
            trustheart_repair_app_autoload($loader, $path);
        }

        return $path;
    }
}

if (! function_exists('trustheart_storage_root')) {
    /** Durable storage root when the shared directory exists, else the classic one. */
    function trustheart_storage_root(): string
    {
        $shared = trustheart_shared_root();
        if ($shared !== null) {
            $dir = $shared.'/storage';
            if (is_dir($dir) || @mkdir($dir, 0755, true)) {
                foreach ([
                    'app', 'app/public', 'app/private', 'app/framework',
                    'app/framework/cache', 'app/framework/cache/data',
                    'app/framework/sessions', 'app/framework/views',
                    'framework', 'framework/cache', 'framework/sessions',
                    'framework/testing', 'framework/views', 'logs',
                ] as $sub) {
                    if (! is_dir($dir.'/'.$sub)) {
                        @mkdir($dir.'/'.$sub, 0755, true);
                    }
                }

                return $dir;
            }
        }

        return trustheart_deploy_base().'/storage';
    }
}

if (! function_exists('trustheart_env_path')) {
    /** Durable .env location: shared copy wins, classic path otherwise. */
    function trustheart_env_path(): string
    {
        $shared = trustheart_shared_root();
        if ($shared !== null && is_file($shared.'/.env')) {
            return $shared.'/.env';
        }

        $classic = trustheart_deploy_base().'/.env';
        if (is_file($classic)) {
            return $classic;
        }

        // No .env yet — future writes go to the durable location when active.
        return ($shared !== null ? $shared : trustheart_deploy_base()).'/.env';
    }
}

if (! function_exists('trustheart_install_lock')) {
    function trustheart_install_lock(): string
    {
        return trustheart_storage_root().'/app/install.lock';
    }
}

if (! function_exists('trustheart_try_self_provision')) {
    /**
     * Pre-install only: download the CI-built production vendor/ archive and
     * extract it into the shared directory. Idempotent; guarded by a lock
     * file. Returns a short status string for the install-check page.
     */
    function trustheart_try_self_provision(): string
    {
        $target = trustheart_shared_target();
        if ($target === null) {
            return 'no writable location outside the deployment tree was found';
        }

        if (! is_dir($target) && ! @mkdir($target, 0755, true)) {
            return 'could not create '.$target;
        }

        $lock = @fopen($target.'/.provision.lock', 'c');
        if ($lock === false || ! flock($lock, LOCK_EX | LOCK_NB)) {
            return 'another provisioning attempt is already running';
        }

        try {
            $zipPath = $target.'/vendor-no-dev.zip';

            if (! is_file($zipPath)) {
                $url = 'https://github.com/jimtech1989/Dating/releases/download/vendor-latest/vendor-no-dev.zip';
                $data = trustheart_http_get($url);
                if ($data === null || strlen($data) < 1000000) {
                    @unlink($zipPath);

                    return 'download from '.$url.' failed (size '.($data === null ? '0' : (string) strlen($data)).')';
                }
                file_put_contents($zipPath, $data);
            }

            if (! class_exists('ZipArchive')) {
                return 'PHP ext-zip (ZipArchive) is not available — upload and extract the zip manually';
            }

            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                return 'the downloaded archive could not be opened';
            }
            $zip->extractTo($target);
            $zip->close();

            if (! is_file($target.'/vendor/autoload.php')) {
                return 'the archive extracted but vendor/autoload.php is still missing';
            }

            return 'ok';
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}

if (! function_exists('trustheart_http_get')) {
    /** Small HTTPS GET helper (curl when available). */
    function trustheart_http_get(string $url): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_CONNECTTIMEOUT => 15,
                CURLOPT_TIMEOUT => 300,
                CURLOPT_USERAGENT => 'LoveConnect-Installer',
            ]);
            $data = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            return (is_string($data) && $code === 200) ? $data : null;
        }

        $ctx = stream_context_create(['http' => ['timeout' => 300, 'follow_location' => 1]]);
        $data = @file_get_contents($url, false, $ctx);

        return is_string($data) ? $data : null;
    }
}
