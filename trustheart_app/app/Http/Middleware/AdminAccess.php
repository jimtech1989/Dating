<?php

namespace App\Http\Middleware;

use App\Http\Controllers\Auth\AdminLoginController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gate for the /admin console: guests go to /admin/login (not the member
 * login), banned accounts are logged out, non-staff get 403, and staff
 * without confirmed 2FA are sent to enrolment first.
 */
class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user === null) {
            return redirect()->route('admin.login');
        }

        if ($user->is_banned ?? false) {
            Auth::logout();

            return redirect()->route('admin.login')->withErrors([
                'email' => __('Your account is not permitted to access this area.'),
            ]);
        }

        if (! $user->hasAnyRole(AdminLoginController::ADMIN_ROLES)) {
            abort(403, 'Forbidden.');
        }

        // Admins must have confirmed 2FA before using the console.
        if ($user->hasAnyRole(['super-admin', 'admin'])
            && $user->two_factor_confirmed_at === null
            && ! $request->routeIs('2fa.*', 'logout')) {
            return redirect()->route('2fa.setup');
        }

        return $next($request);
    }
}
