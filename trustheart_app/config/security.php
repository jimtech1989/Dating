<?php

/*
| ---------------------------------------------------------------------------
| AMOUR.COM — security configuration (F-SEC2 / hardening)
| ---------------------------------------------------------------------------
| All hardening knobs in one place: CSP, rate limits, password policy and
| blocklists. Business values live in DB settings; these are platform
| safety rails.
*/

return [

    // Content-Security-Policy applied by SecurityHeaders middleware.
    'csp' => env(
        'SECURITY_CSP',
        "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: blob:; media-src 'self' blob:; connect-src 'self' wss: https:; frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'"
    ),

    // Rate limits (requests per minute) for sensitive surfaces.
    'rate_limits' => [
        'login' => env('SECURITY_RL_LOGIN', 10),
        'register' => env('SECURITY_RL_REGISTER', 5),
        'password_reset' => env('SECURITY_RL_RESET', 5),
        'otp' => env('SECURITY_RL_OTP', 5),
        'checkout' => env('SECURITY_RL_CHECKOUT', 10),
        'messages' => env('SECURITY_RL_MESSAGES', 60),
        'search' => env('SECURITY_RL_SEARCH', 30),
        'api' => env('SECURITY_RL_API', 60),
    ],

    // Password policy (mirrors F-AUTH-014, enforced server-side).
    'password' => [
        'min_length' => (int) env('SECURITY_PASSWORD_MIN', 10),
        'require_mixed_case' => true,
        'require_number' => true,
        'require_symbol' => true,
        'history_keep' => 5,
        'max_age_days' => (int) env('SECURITY_PASSWORD_MAX_AGE', 365),
    ],

    // Session hardening.
    'session' => [
        'regenerate_on_login' => true,
        'expire_on_close' => false,
        'timeout_warn_seconds' => 120,
    ],

    // Login lockout (maps to AccountLockoutService DELAYS).
    'lockout' => [
        'max_attempts' => 15,
        'decay_minutes' => 240,
    ],

    // Uploads.
    'uploads' => [
        'max_bytes' => 8 * 1024 * 1024,
        'allowed_mimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'strip_exif' => true,
    ],

    // Blocked probe keywords appended to BlockExploitProbes (tenant-extensible).
    'probe_paths' => [],
    'bad_agents' => [],

    // Admin actions that always require fresh re-auth.
    'step_up_routes' => [
        'admin.users.ban', 'admin.users.unban', 'admin.payments.refund',
        'admin.tenants.update', 'admin.settings.update',
    ],
];
