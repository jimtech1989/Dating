<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorPassed
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user !== null
            && $user->two_factor_confirmed_at !== null
            && ! $request->session()->has('two_factor_passed')) {
            return redirect()->route('2fa.challenge');
        }

        return $next($request);
    }
}
