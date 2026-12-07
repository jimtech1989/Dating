<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps the schema current across cPanel deploys where there is no SSH and
 * no console: whenever migration files exist that the `migrations` table has
 * not recorded, run `migrate --force` once behind a lock. Without this, fix
 * migrations can never apply after the installer locks itself — e.g. a
 * wrong-password attempt kept 500ing on a NOT NULL column until someone
 * could run migrate by hand.
 */
class AutoMigrate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('testing') || ! function_exists('trustheart_install_lock') || ! trustheart_install_lock()) {
            return $next($request);
        }

        try {
            $lock = @fopen(storage_path('framework/.automigrate.lock'), 'c');
            if ($lock !== false) {
                if (flock($lock, LOCK_EX | LOCK_NB)) {
                    try {
                        // --isolated makes concurrent requests skip instead of
                        // racing the same DDL.
                        Artisan::call('migrate', ['--force' => true, '--isolated' => true]);
                    } finally {
                        flock($lock, LOCK_UN);
                    }
                }
                fclose($lock);
            }
        } catch (\Throwable $e) {
            // A deploy hiccup must never take the site down; the error lands
            // in laravel.log (visible on the install-check page).
            report($e);
        }

        return $next($request);
    }
}
