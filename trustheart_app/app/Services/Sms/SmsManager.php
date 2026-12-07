<?php

namespace App\Services\Sms;

use App\Services\Sms\Contracts\SmsSender;
use Illuminate\Support\Facades\Cache;

/**
 * Resolves SMS drivers with per-country routing and fallback rotation.
 */
class SmsManager
{
    /** @var array<string, SmsSender>|null */
    protected ?array $resolved = null;

    public function driver(string $id): SmsSender
    {
        if ($this->resolved !== null && isset($this->resolved[$id])) {
            return $this->resolved[$id];
        }

        $config = config("sms.providers.{$id}");

        if (! is_array($config) || ! isset($config['driver'])) {
            throw new \InvalidArgumentException("Unknown SMS provider [{$id}].");
        }

        return $this->resolved[$id] = app()->make($config['driver'], ['id' => $id, 'config' => $config]);
    }

    /**
     * Send via the routing chain for the recipient's country, with fallback.
     */
    public function send(string $to, string $message, string $purpose = 'transactional', array $options = []): SmsResult
    {
        $chain = $this->chainFor($to, $options['country'] ?? null);
        $errors = [];

        foreach ($chain as $id) {
            $driver = $this->driver($id);

            if (! $driver->isConfigured()) {
                $errors[$id] = 'not configured';
                continue;
            }

            $result = $driver->send($to, $message, $purpose, $options);

            if ($result->ok) {
                return $result;
            }

            $errors[$id] = $result->error ?? 'failed';
        }

        return new SmsResult(ok: false, error: 'All SMS providers failed: '.json_encode($errors));
    }

    /** OTP traffic always uses the top-priority chain. */
    public function sendOtp(string $to, string $code, array $options = []): SmsResult
    {
        $message = __('Your LoveConnect verification code is :code. It expires in 10 minutes.', ['code' => $code]);

        return $this->send($to, $message, 'otp', $options + ['priority' => true]);
    }

    /** @return list<string> */
    public function chainFor(string $to, ?string $country = null): array
    {
        $country ??= $this->guessCountry($to);
        $routing = config('sms.routing', []);

        return array_values((array) ($routing[$country] ?? $routing['*'] ?? config('sms.fallback_order', [])));
    }

    protected function guessCountry(string $to): string
    {
        return match (true) {
            str_starts_with($to, '+254') => 'KE',
            str_starts_with($to, '+234') => 'NG',
            str_starts_with($to, '+233') => 'GH',
            str_starts_with($to, '+256') => 'UG',
            str_starts_with($to, '+255') => 'TZ',
            str_starts_with($to, '+27') => 'ZA',
            str_starts_with($to, '+44') => 'GB',
            str_starts_with($to, '+1') => 'US',
            str_starts_with($to, '+971') => 'AE',
            default => '*',
        };
    }

    /** @return array<string, array<string, mixed>> */
    public function health(): array
    {
        $out = [];

        foreach (array_keys(config('sms.providers', [])) as $id) {
            $driver = $this->driver($id);
            $out[$id] = ['label' => $driver->label(), 'configured' => $driver->isConfigured()];
        }

        return $out;
    }
}
