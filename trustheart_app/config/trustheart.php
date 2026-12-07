<?php

/*
|--------------------------------------------------------------------------
| TrustHeart (LoveConnect) — core domain configuration
|--------------------------------------------------------------------------
*/

return [

    'brand' => [
        'name' => env('APP_NAME', 'LoveConnect'),
        'tagline' => 'Find Love. Build Together.',
        'codename' => 'TrustHeart',
    ],

    /*
    |--------------------------------------------------------------------------
    | Installer
    |--------------------------------------------------------------------------
    */
    'install' => [
        'lock_file' => storage_path('app/install.lock'),
        'min_php' => '8.2',
        'required_extensions' => [
            'bcmath', 'curl', 'exif', 'fileinfo', 'gd', 'intl',
            'mbstring', 'openssl', 'pdo_mysql', 'zip',
        ],
        'writable_paths' => [
            'storage', 'bootstrap/cache', 'public_html',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Verification (live head-motion liveness — no static selfies)
    |--------------------------------------------------------------------------
    */
    'verification' => [
        'liveness_threshold' => (float) env('VERIFICATION_LIVENESS_THRESHOLD', 0.85),
        'face_match_threshold' => (float) env('VERIFICATION_FACE_MATCH_THRESHOLD', 0.80),
        'spoof_threshold' => (float) env('VERIFICATION_SPOOF_THRESHOLD', 0.70),
        'max_attempts_per_day' => 5,
        'challenge_directions' => ['left', 'right', 'up', 'down'],
        'frames_retention_days' => 30,
        'reverify_every_months' => 12,
        'badge_types' => ['email', 'phone', 'face', 'id', 'video'],
        'trust_copy' => 'Every profile with a ✓ has passed live face motion verification — no static selfies accepted.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Chat credits & free tier
    |--------------------------------------------------------------------------
    */
    'chat' => [
        'free_daily_messages' => 5,
        'verified_bonus_daily_messages' => 10,
        'credits_per_message' => 1,
        'low_balance_threshold' => 10,
        'max_attachment_mb' => 10,
        'allowed_attachment_mimes' => ['jpg', 'jpeg', 'png', 'webp', 'mp3', 'm4a', 'ogg'],
        'delete_for_everyone_window_minutes' => 10,
        'edit_window_minutes' => 15,
    ],

    /*
    |--------------------------------------------------------------------------
    | Trust & Safety
    |--------------------------------------------------------------------------
    */
    'safety' => [
        'min_age' => 18,
        'max_daily_likes_free' => 50,
        'max_daily_super_likes_free' => 3,
        'strike_levels' => ['warning', 'shadow_ban', 'ban'],
        'prohibited_countries' => ['KP', 'IR', 'SY', 'CU'],
        'scam_phrases' => [
            'send me money', 'western union', 'moneygram', 'gift card',
            'bitcoin wallet', 'crypto investment', 'send money', 'wire transfer',
            'pay my', 'bank transfer', 'iTunes card', 'steam card',
            'customs fee', 'stranded', 'need money urgently', 'paypal.me',
            'mpesa number', 'till number', 'paybill', 'send cash',
            'sugar mummy', 'sugar daddy', 'nude', 'whatsapp me +',
            'telegram me @', 'investment opportunity', 'forex trading',
            'loan offer', 'lottery win', 'inheritance',
        ],
        'external_link_pattern' => '/https?:\/\/|www\.|\bt\.me\/|wa\.me\/|bit\.ly\//i',
        'report_categories' => [
            'scam', 'spam', 'harassment', 'explicit_content', 'impersonation',
            'minor', 'money_solicitation', 'fake_profile', 'other',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Currencies & FX (admin sets base price in KES)
    |--------------------------------------------------------------------------
    */
    'currency' => [
        'base' => env('PAYMENTS_CURRENCY_BASE', 'KES'),
        'supported' => [
            'KES' => ['symbol' => 'KSh', 'decimals' => 0],
            'USD' => ['symbol' => '$', 'decimals' => 2],
            'EUR' => ['symbol' => '€', 'decimals' => 2],
            'GBP' => ['symbol' => '£', 'decimals' => 2],
            'CAD' => ['symbol' => 'C$', 'decimals' => 2],
            'AUD' => ['symbol' => 'A$', 'decimals' => 2],
            'AED' => ['symbol' => 'د.إ', 'decimals' => 2],
            'NGN' => ['symbol' => '₦', 'decimals' => 2],
            'GHS' => ['symbol' => '₵', 'decimals' => 2],
            'ZAR' => ['symbol' => 'R', 'decimals' => 2],
            'UGX' => ['symbol' => 'USh', 'decimals' => 0],
            'TZS' => ['symbol' => 'TSh', 'decimals' => 0],
            'RWF' => ['symbol' => 'FRw', 'decimals' => 0],
        ],
        'geo_defaults' => [
            'KE' => 'KES', 'NG' => 'NGN', 'GH' => 'GHS', 'ZA' => 'ZAR',
            'UG' => 'UGX', 'TZ' => 'TZS', 'RW' => 'RWF',
            'US' => 'USD', 'GB' => 'GBP', 'DE' => 'EUR', 'FR' => 'EUR',
            'IT' => 'EUR', 'ES' => 'EUR', 'NL' => 'EUR', 'IE' => 'EUR',
            'CA' => 'CAD', 'AU' => 'AUD', 'AE' => 'AED', 'SA' => 'AED',
            'QA' => 'AED', 'OM' => 'AED', 'KW' => 'AED', 'BH' => 'AED',
        ],
        'fx_cache_minutes' => (int) env('PAYMENTS_FX_CACHE_MINUTES', 360),
    ],

    /*
    |--------------------------------------------------------------------------
    | Locales
    |--------------------------------------------------------------------------
    */
    'locales' => ['en', 'sw'],

    /*
    |--------------------------------------------------------------------------
    | Data retention (days)
    |--------------------------------------------------------------------------
    */
    'retention' => [
        'liveness_frames' => 30,
        'login_history' => 180,
        'audit_logs' => 730,
        'sms_logs' => 365,
        'email_logs' => 365,
        'soft_deleted_accounts' => 30,
        'webhook_payloads' => 180,
    ],

];
