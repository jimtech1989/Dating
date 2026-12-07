<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\TrackLoginDevice;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Staff console login at /admin/login. Same credentials as the main site but
 * restricted to accounts with an admin role; everyone else is rejected with a
 * validation error (never a 500 or a silent redirect).
 */
class AdminLoginController extends Controller
{
    public const ADMIN_ROLES = ['super-admin', 'admin', 'moderator', 'support'];

    public function create()
    {
        return view('auth.admin-login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::lower($request->input('email')).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts('login:'.$throttleKey, 5)) {
            throw ValidationException::withMessages([
                'email' => __('Too many login attempts. Please try again in :seconds seconds.', [
                    'seconds' => RateLimiter::availableIn('login:'.$throttleKey),
                ]),
            ]);
        }

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit('login:'.$throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        $user = Auth::user();

        if ($user->is_banned || ! $user->hasAnyRole(self::ADMIN_ROLES)) {
            Auth::logout();
            RateLimiter::hit('login:'.$throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => __('This account has no administration access.'),
            ]);
        }

        RateLimiter::clear('login:'.$throttleKey);

        $request->session()->regenerate();

        LoginHistory::query()->create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'device_fingerprint' => TrackLoginDevice::fingerprint($request),
            'successful' => true,
            'logged_in_at' => now(),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }
}
