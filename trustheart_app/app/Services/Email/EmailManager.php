<?php

namespace App\Services\Email;

use App\Services\Email\Contracts\EmailProvider;

/**
 * Resolves bulk-email providers with per-campaign selection and fallback.
 */
class EmailManager
{
    /** @var array<string, EmailProvider>|null */
    protected ?array $resolved = null;

    public function driver(?string $id = null): EmailProvider
    {
        $id ??= config('emailproviders.default', 'smtp');

        if ($this->resolved !== null && isset($this->resolved[$id])) {
            return $this->resolved[$id];
        }

        $config = config("emailproviders.providers.{$id}");

        if (! is_array($config) || ! isset($config['driver'])) {
            throw new \InvalidArgumentException("Unknown email provider [{$id}].");
        }

        return $this->resolved[$id] = app()->make($config['driver'], ['id' => $id, 'config' => $config]);
    }

    public function send(EmailMessage $message, ?string $providerId = null): EmailResult
    {
        $chain = $providerId !== null
            ? [$providerId, ...config('emailproviders.fallback_order', [])]
            : config('emailproviders.fallback_order', [config('emailproviders.default')]);

        $errors = [];

        foreach (array_unique($chain) as $id) {
            try {
                $provider = $this->driver($id);
            } catch (\InvalidArgumentException) {
                continue;
            }

            if (! $provider->isConfigured()) {
                $errors[$id] = 'not configured';
                continue;
            }

            $result = $provider->send($message);

            if ($result->ok) {
                return $result;
            }

            $errors[$id] = $result->error ?? 'failed';
        }

        return new EmailResult(ok: false, error: 'All email providers failed: '.json_encode($errors));
    }

    /** @return array<string, array<string, mixed>> */
    public function health(): array
    {
        $out = [];

        foreach (array_keys(config('emailproviders.providers', [])) as $id) {
            $provider = $this->driver($id);
            $out[$id] = ['label' => $provider->label(), 'configured' => $provider->isConfigured()];
        }

        return $out;
    }
}
