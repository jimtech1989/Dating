<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Http\Middleware\TrackLoginDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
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

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit('login:'.$throttleKey, 60);

            LoginHistory::query()->create([
                'user_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'device_fingerprint' => TrackLoginDevice::fingerprint($request),
                'successful' => false,
                'failure_reason' => 'invalid_credentials',
                'logged_in_at' => now(),
            ]);

            throw ValidationException::withMessages([
                'email' => __('These credentials do not match our records.'),
            ]);
        }

        RateLimiter::clear('login:'.$throttleKey);

        $user = Auth::user();

        if ($user->is_banned) {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => __('This account has been banned. Contact support to appeal.'),
            ]);
        }

        $request->session()->regenerate();

        LoginHistory::query()->create([
            'user_id' => $user->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
            'device_fingerprint' => TrackLoginDevice::fingerprint($request),
            'successful' => true,
            'logged_in_at' => now(),
        ]);

        if ($user->two_factor_confirmed_at !== null) {
            return redirect()->route('2fa.challenge');
        }

        return redirect()->intended(route('discover'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
