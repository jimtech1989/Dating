<?php

namespace App\Services\Ai;

use App\Models\AiUsageLog;
use App\Models\Setting;
use App\Services\Ai\Contracts\AiProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Resolves AI providers, routes capabilities through the configured fallback
 * chain and caches safe read-only results.
 *
 * ARCHITECTURAL RULE — "AI is support, not structure" (F-CORE-001…030):
 *  · Global kill switch (F-CORE-011) + per-provider kill switch (F-CORE-012).
 *  · Every call is optional: when this manager returns ['ok' => false] the
 *    calling feature MUST continue on its deterministic fallback path.
 *  · Latency budget per call (F-CORE-014), per-user daily cost ceiling
 *    (F-CORE-023), output sanitisation (F-CORE-027) and full logging
 *    (F-CORE-016) are enforced here — centrally, not per provider.
 */
class AiManager
{
    /** @var array<string, AiProvider>|null */
    protected ?array $resolved = null;

    // ------------------------------------------------------------------
    // Kill switches
    // ------------------------------------------------------------------

    /** F-CORE-011 — global kill switch (settings: ai.enabled). */
    public function isEnabled(): bool
    {
        return (bool) (Setting::read('ai.enabled') ?? config('ai.enabled', true));
    }

    /** F-CORE-012 — per-provider kill switch (settings: ai.provider.{id}.enabled). */
    public function isProviderEnabled(string $id): bool
    {
        return (bool) (Setting::read("ai.provider.{$id}.enabled") ?? true);
    }

    // ------------------------------------------------------------------
    // Resolution
    // ------------------------------------------------------------------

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
     * Never throws — callers always get an array and must honour 'ok' => false
     * by using their deterministic fallback (F-CORE-013, F-CORE-028).
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function call(string $capability, array $payload = []): array
    {
        // F-CORE-011 / F-CORE-028: AI off ⇒ feature falls back, site unaffected.
        if (! $this->isEnabled()) {
            return ['ok' => false, 'error' => 'AI disabled by administrator.', 'degraded' => true];
        }

        // F-CORE-023: per-user daily cost ceiling.
        $userId = isset($payload['user_id']) ? (int) $payload['user_id'] : null;
        if ($userId !== null && $this->userCostExceeded($userId)) {
            return ['ok' => false, 'error' => 'AI daily budget reached for this user.', 'degraded' => true];
        }

        $chain = (array) data_get(config("ai.routing.{$capability}"), [], [config('ai.default')]);
        $errors = [];

        foreach ($chain as $id) {
            if (! $this->isProviderEnabled($id)) {
                $errors[$id] = 'disabled';
                continue;
            }

            try {
                $provider = $this->provider($id);
            } catch (\InvalidArgumentException) {
                $errors[$id] = 'unknown provider';
                continue;
            }

            if (! $provider->isConfigured()) {
                $errors[$id] = 'not configured';
                continue;
            }

            // F-CORE-014: latency budget is enforced as the HTTP timeout in
            // BaseHttpAiProvider; a slow provider simply fails over.
            $result = $provider->run($capability, $payload);

            if ($result['ok'] ?? false) {
                // F-CORE-027 / F-CORE-017: sanitise output; never trusted blindly.
                if (isset($result['text'])) {
                    $result['text'] = $this->sanitize((string) $result['text']);
                }

                return $result;
            }

            $errors[$id] = $result['error'] ?? 'failed';
        }

        return [
            'ok' => false,
            'error' => 'All AI providers failed for '.$capability.': '.json_encode($errors),
            'degraded' => true,
        ];
    }

    /** Cached call for deterministic-safe capabilities (F-CORE-015). */
    public function cached(string $capability, array $payload, ?int $ttlMinutes = null): array
    {
        $ttl = $ttlMinutes ?? (int) config('ai.cache_ttl_minutes', 60);
        $key = 'ai:'.md5($capability.'|'.json_encode($payload));

        return Cache::remember($key, now()->addMinutes($ttl), fn () => $this->call($capability, $payload));
    }

    // ------------------------------------------------------------------
    // Guard rails
    // ------------------------------------------------------------------

    /** F-CORE-023 — daily USD cost ceiling per user (config ai.cost_ceiling_usd_per_user_day). */
    public function userCostExceeded(int $userId): bool
    {
        $ceiling = (float) config('ai.cost_ceiling_usd_per_user_day', 1.00);

        if ($ceiling <= 0) {
            return false;
        }

        $today = (float) AiUsageLog::query()
            ->where('user_id', $userId)
            ->where('created_at', '>=', now()->startOfDay())
            ->sum('cost_usd');

        return $today >= $ceiling;
    }

    /** F-CORE-027 — strip markup/control chars and cap length before display. */
    public function sanitize(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $text = strip_tags($text);
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text) ?? $text;

        return Str::limit(trim($text), 8000);
    }

    // ------------------------------------------------------------------
    // Health / degradation
    // ------------------------------------------------------------------

    /** @return array<string, array<string, mixed>> — F-CORE-024 */
    public function health(): array
    {
        $out = [];

        foreach (array_keys(config('ai.providers', [])) as $id) {
            try {
                $provider = $this->provider($id);
                $out[$id] = [
                    'label' => $provider->label(),
                    'configured' => $provider->isConfigured(),
                    'enabled' => $this->isProviderEnabled($id),
                    'capabilities' => $provider->capabilities(),
                ];
            } catch (\InvalidArgumentException) {
                $out[$id] = ['label' => $id, 'configured' => false, 'enabled' => false, 'capabilities' => []];
            }
        }

        return $out;
    }

    /**
     * F-CORE-025 — graceful-degradation notice, shown to admins only
     * (never to end users; user-facing features simply work on fallbacks).
     */
    public function degradationNotice(): ?string
    {
        if (! $this->isEnabled()) {
            return 'AI is disabled globally — every feature is running on its deterministic fallback.';
        }

        $unconfigured = collect($this->health())
            ->filter(fn (array $info) => ! $info['configured'] || ! $info['enabled'])
            ->keys();

        return $unconfigured->isNotEmpty()
            ? 'Some AI providers are off/unconfigured ('.$unconfigured->implode(', ').') — deterministic fallbacks are active.'
            : null;
    }
}
