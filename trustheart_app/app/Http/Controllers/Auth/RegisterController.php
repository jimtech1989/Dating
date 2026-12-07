<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Gender;
use App\Enums\Orientation;
use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\User;
use App\Services\Sms\SmsManager;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register', [
            'genders' => Gender::options(),
            'orientations' => Orientation::options(),
        ]);
    }

    public function store(Request $request, SmsManager $sms)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:32',
            'password' => 'required|string|min:12|confirmed',
            'dob' => 'required|date|before:today',
            'gender' => 'required|string',
            'orientation' => 'required|string',
            'country' => 'required|string|size:2',
            'terms' => 'accepted',
        ]);

        // Age gate: 18+
        $age = \Carbon\Carbon::parse($request->input('dob'))->age;
        if ($age < config('trustheart.safety.min_age', 18)) {
            return back()->withErrors(['dob' => 'You must be 18 or older to join LoveConnect.'])->withInput();
        }

        $user = User::query()->create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => Hash::make($request->input('password')),
            'gender' => $request->input('gender'),
            'orientation' => $request->input('orientation'),
            'dob' => $request->input('dob'),
            'country' => $request->input('country'),
            'city' => $request->input('city'),
            'timezone' => $request->input('timezone') ?? 'Africa/Nairobi',
            'locale' => $request->input('locale') ?? 'en',
            'currency' => $request->input('currency') ?? 'KES',
            'referral_code' => Str::upper(Str::random(8)),
            'onboarding_step' => 1,
        ]);

        Profile::query()->create(['user_id' => $user->id]);

        // Consent records (GDPR / Kenya DPA 2019).
        foreach (['terms', 'privacy', 'marketing'] as $type) {
            if ($request->boolean($type, $type !== 'marketing')) {
                $user->consents()->create([
                    'type' => $type,
                    'version' => '2026-01',
                    'granted' => true,
                    'ip_address' => $request->ip(),
                    'user_agent' => substr((string) $request->userAgent(), 0, 500),
                    'granted_at' => now(),
                ]);
            }
        }

        event(new Registered($user));

        // Phone OTP (mandatory verification).
        $code = (string) random_int(100000, 999999);
        $request->session()->put('otp', ['code' => Hash::make($code), 'expires_at' => now()->addMinutes(10)]);
        $sms->sendOtp($user->phone, $code, ['user_id' => $user->id]);

        Auth::login($user);

        return redirect()->route('otp.show');
    }
}
