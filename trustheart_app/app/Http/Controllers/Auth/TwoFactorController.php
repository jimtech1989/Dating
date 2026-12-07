<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    public function setup(Request $request)
    {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $request->session()->put('2fa_secret', $secret);

        return view('auth.2fa-setup', [
            'secret' => $secret,
            'qrCode' => $google2fa->getQRCodeUrl(
                config('app.name'),
                $request->user()->email,
                $secret
            ),
        ]);
    }

    public function enable(Request $request)
    {
        $request->validate(['code' => 'required|string|size:6']);

        $secret = $request->session()->get('2fa_secret');
        $google2fa = new Google2FA();

        if ($secret === null || ! $google2fa->verifyKey($secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Invalid authenticator code.']);
        }

        $recoveryCodes = collect(range(1, 8))->map(fn () => str_random_like())->all();

        $request->user()->forceFill([
            'two_factor_secret' => Crypt::encryptString($secret),
            'two_factor_recovery_codes' => Crypt::encryptString(implode("\n", $recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->put('two_factor_passed', true);

        return redirect()->route('home')->with([
            'status' => 'Two-factor authentication enabled.',
            'recovery_codes' => $recoveryCodes,
        ]);
    }

    public function challenge()
    {
        return view('auth.2fa-challenge');
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $user = $request->user();
        $google2fa = new Google2FA();
        $secret = Crypt::decryptString($user->two_factor_secret);

        $valid = $google2fa->verifyKey($secret, $request->input('code'));

        if (! $valid) {
            // Recovery codes fallback.
            $codes = explode("\n", Crypt::decryptString($user->two_factor_recovery_codes));
            $valid = in_array($request->input('code'), $codes, true);
        }

        if (! $valid) {
            return back()->withErrors(['code' => 'Invalid code.']);
        }

        $request->session()->put('two_factor_passed', true);

        return redirect()->intended(route('discover'));
    }
}

/**
 * Compact recovery-code generator (kept local to avoid a global helper).
 */
function str_random_like(): string
{
    return substr(bin2hex(random_bytes(4)), 0, 4).'-'.substr(bin2hex(random_bytes(4)), 0, 4);
}
