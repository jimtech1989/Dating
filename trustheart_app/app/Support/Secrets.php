<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

/**
 * Encryption-at-rest helper for API keys, gateway secrets and PII.
 * All values written through this class are AES-256-CBC encrypted with APP_KEY.
 */
class Secrets
{
    public static function encryptValue(string $plain): string
    {
        return Crypt::encryptString($plain);
    }

    public static function decryptValue(?string $cipher): ?string
    {
        if ($cipher === null || $cipher === '') {
            return null;
        }

        try {
            return Crypt::decryptString($cipher);
        } catch (DecryptException) {
            return null;
        }
    }

    /**
     * Redact a secret for display in admin UIs ("sk_live_••••1234").
     */
    public static function mask(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $tail = substr($value, -4);

        return str_repeat('•', 8).$tail;
    }
}
