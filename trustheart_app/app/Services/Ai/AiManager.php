<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiProvider;
use Illuminate\Support\Facades\Cache;

/**
 * Resolves AI providers, routes capabilities through the configured fallback
 * chain and caches safe read-only results.
 */
class AiManager
{
    /** @var array<string, AiProvider>|null */
    protected ?array $resolved = null;

    public function provider(string $id): AiProvider
    {
        if ($this->resolved !== null && isset($this->resolved[$id])) {
            return $this->resolved[$id];
        }

        $config = config("ai.providers.{$id}");

        if (! is_array($config) || ! isset($config['driver'])) {
            throw new \InvalidArgumentException("Unknown AI provider [{$id}].");
        }

        $provider = app()->make($config['driver'], ['id' => $id, 'config' => $config]);

        return $this->resolved[$id] = $provider;
    }

    /**
     * Execute a capability using the routing chain with automatic failover.
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function call(string $capability, array $payload = []): array
    {
        $chain = (array) data_get(config("ai.routing.{$capability}"), [], [config('ai.default')]);

        $errors = [];

        foreach ($chain as $id) {
            $provider = $this->provider($id);

            if (! $provider->isConfigured()) {
                $errors[$id] = 'not configured';
                continue;
            }

            $result = $provider->run($capability, $payload);

            if ($result['ok'] ?? false) {
                return $result;
            }

            $errors[$id] = $result['error'] ?? 'failed';
        }

        return ['ok' => false, 'error' => 'All AI providers failed for '.$capability.': '.json_encode($errors)];
    }

    /** Cached call for deterministic-safe capabilities. */
    public function cached(string $capability, array $payload, ?int $ttlMinutes = null): array
    {
        $ttl = $ttlMinutes ?? (int) config('ai.cache_ttl_minutes', 60);
        $key = 'ai:'.md5($capability.'|'.json_encode($payload));

        return Cache::remember($key, now()->addMinutes($ttl), fn () => $this->call($capability, $payload));
    }

    /** @return array<string, array<string, mixed>> */
    public function health(): array
    {
        $out = [];

        foreach (array_keys(config('ai.providers', [])) as $id) {
            $provider = $this->provider($id);
            $out[$id] = [
                'label' => $provider->label(),
                'configured' => $provider->isConfigured(),
                'capabilities' => $provider->capabilities(),
            ];
        }

        return $out;
    }
}
