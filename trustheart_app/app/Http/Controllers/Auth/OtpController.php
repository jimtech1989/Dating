<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Sms\SmsManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class OtpController extends Controller
{
    public function show()
    {
        return view('auth.otp');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $session = $request->session()->get('otp', []);

        if (($session['expires_at'] ?? null) === null || \Carbon\Carbon::parse($session['expires_at'])->isPast()) {
            return back()->withErrors(['code' => 'This code has expired. Request a new one.']);
        }

        if (! Hash::check($request->input('code'), $session['code'] ?? '')) {
            return back()->withErrors(['code' => 'Incorrect verification code.']);
        }

        $request->user()->forceFill(['phone_verified_at' => now()])->save();
        $request->session()->forget('otp');

        return redirect()->route('verification.show')->with('status', 'Phone verified! One more step — face liveness verification.');
    }

    public function resend(Request $request, SmsManager $sms)
    {
        $throttle = 'otp-resend:'.$request->user()->id;

        if (RateLimiter::tooManyAttempts($throttle, 3)) {
            return back()->withErrors(['code' => 'Please wait before requesting another code.']);
        }

        RateLimiter::hit($throttle, 600);

        $code = (string) random_int(100000, 999999);
        $request->session()->put('otp', ['code' => Hash::make($code), 'expires_at' => now()->addMinutes(10)]);
        $sms->sendOtp($request->user()->phone, $code, ['user_id' => $request->user()->id]);

        return back()->with('status', 'A new code has been sent.');
    }

    public function verifyEmail(Request $request, int $id, string $hash)
    {
        $user = \App\Models\User::findOrFail($id);

        if (! hash_equals(sha1($user->email), $hash)) {
            abort(403);
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        return redirect()->route('home')->with('status', 'Email verified. Welcome to LoveConnect!');
    }
}
