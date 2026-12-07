<?php

namespace App\Services\Security;

use App\Models\IntegrationProvider;

/**
 * CAPTCHA provider registry (F-CAP-001…020): 12 drivers, one active per
 * tenant, keys encrypted in integration_providers, admin-testable.
 */
class CaptchaManager
{
    public const DRIVERS = [
        'recaptcha_v2', 'recaptcha_v3', 'recaptcha_enterprise', 'turnstile',
        'hcaptcha', 'hcaptcha_enterprise', 'friendly_captcha', 'arkose',
        'geetest_v4', 'altcha', 'mtcaptcha', 'prosopo',
    ];

    /** Surfaces where CAPTCHA applies (F-CAP-016). */
    public const SURFACES = [
        'login', 'register', 'forgot-password', 'reset-password', 'contact',
        'report', 'checkout', 'message-first-send', 'search-anonymous',
    ];

    public function active(): ?IntegrationProvider
    {
        return IntegrationProvider::query()
            ->where('kind', 'captcha')
            ->where('enabled', true)
            ->first();
    }

    public function isActive(): bool
    {
        return $this->active() !== null;
    }

    /** Verify a token against the active provider. Never throws (F-CAP-017). */
    public function verify(?string $token, ?string $ip = null): bool
    {
        $provider = $this->active();

        if ($provider === null) {
            return true; // F-CAP-020 — disabled (admin warned); treat as pass
        }

        if (blank($token)) {
            $this->logFailure($provider, 'empty_token');

            return false;
        }

        try {
            $ok = $this->verifyWith($provider, $token, $ip);
            if (! $ok) {
                $this->logFailure($provider, 'rejected');
            }

            return $ok;
        } catch (\Throwable) {
            $this->logFailure($provider, 'provider_error');

            return false;
        }
    }

    protected function verifyWith(IntegrationProvider $provider, string $token, ?string $ip): bool
    {
        $credentials = $provider->credentialsArray();
        $endpoint = match ($provider->driver) {
            'turnstile' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            'hcaptcha', 'hcaptcha_enterprise' => 'https://api.hcaptcha.com/siteverify',
            'friendly_captcha' => 'https://api.friendlycaptcha.com/api/v1/siteverify',
            default => 'https://www.google.com/recaptcha/api/siteverify',
        };

        $response = \Illuminate\Support\Facades\Http::asForm()
            ->timeout(8)
            ->post($endpoint, array_filter([
                'secret' => $credentials['secret'] ?? '',
                'response' => $token,
                'remoteip' => $ip,
            ]));

        return (bool) ($response->json('success') ?? false);
    }

    protected function logFailure(IntegrationProvider $provider, string $reason): void
    {
        \App\Models\AuditLog::record('captcha.failed', null, $provider, [
            'meta' => ['driver' => $provider->driver, 'reason' => $reason],
        ]);
    }
}
