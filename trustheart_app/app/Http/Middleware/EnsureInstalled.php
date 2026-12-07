<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Blocks all application routes until the installer has finished
 * (storage/app/install.lock exists). The installer itself is exempt.
 */
class EnsureInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        $lockFile = config('trustheart.install.lock_file');

        if (! file_exists($lockFile) && ! $request->routeIs('install.*')) {
            return redirect()->route('install.welcome');
        }

        return $next($request);
    }
}
