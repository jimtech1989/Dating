<?php

namespace App\Http\Middleware;

use App\Models\LoginHistory;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackLoginDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Capture a lightweight device fingerprint for authenticated sessions.
        if (Auth::check() && $request->isMethod('GET') && ! $request->session()->has('device_tracked')) {
            $request->session()->put('device_tracked', true);

            LoginHistory::query()->create([
                'user_id' => Auth::id(),
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'device_fingerprint' => self::fingerprint($request),
                'successful' => true,
                'logged_in_at' => now(),
            ]);
        }

        return $response;
    }

    public static function fingerprint(Request $request): string
    {
        return sha1(implode('|', [
            (string) $request->ip(),
            (string) $request->userAgent(),
            (string) $request->header('Accept-Language'),
            (string) $request->header('Accept-Encoding'),
        ]));
    }
}
