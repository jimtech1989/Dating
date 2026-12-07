<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user === null || ($user->is_banned ?? false)) {
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'email' => __('Your account is not permitted to access this area.'),
            ]);
        }

        if (! $user->hasAnyRole(['super-admin', 'admin', 'moderator', 'support'])) {
            abort(403, 'Forbidden.');
        }

        // Admins must have confirmed 2FA before using the console.
        if (in_array($user->getRoleNames()->first(), ['super-admin', 'admin'], true)
            && $user->two_factor_confirmed_at === null
            && ! $request->routeIs('2fa.*', 'logout')) {
            return redirect()->route('2fa.setup');
        }

        return $next($request);
    }
}
