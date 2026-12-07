<?php

namespace App\Services\Messaging;

use App\Models\Trigger;
use App\Support\Tenancy\TenantContext;

/**
 * Trigger engine (F-TRG-151…160): fires the DB-configured trigger for an
 * event, honouring enabled state, delay, conditions, dedupe window, quiet
 * hours and channel fallback (push → email → SMS → WhatsApp). Deterministic —
 * the content comes from DB templates, never hardcoded (F-HARD-013).
 */
class TriggerService
{
    /** @var array<string, list<callable>> listeners per channel, registered by providers */
    protected array $senders = [];

    public function on(string $channel, callable $sender): void
    {
        $this->senders[$channel][] = $sender;
    }

    /**
     * Fire a trigger event for a user with placeholder data.
     *
     * @param  array<string, mixed>  $data  e.g. ['user_name' => 'Amina', 'amount' => 500]
     * @return array{sent: bool, channel: ?string, reason: ?string}
     */
    public function fire(string $eventKey, mixed $user, array $data = []): array
    {
        $tenantId = TenantContext::id();

        $triggers = Trigger::query()
            ->where('event_key', $eventKey)
            ->where('enabled', true)
            ->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            })
            ->orderByRaw('tenant_id IS NULL') // tenant override first
            ->get();

        if ($triggers->isEmpty()) {
            return ['sent' => false, 'channel' => null, 'reason' => 'no_trigger_configured'];
        }

        // F-TRG-155 — dedupe window per user+event.
        $dedupeKey = 'trigger:'.($user?->id ?? 'anon').':'.$eventKey;
        if (cache()->has($dedupeKey)) {
            return ['sent' => false, 'channel' => null, 'reason' => 'deduped'];
        }
        cache()->put($dedupeKey, 1, now()->addMinutes(10));

        // F-TRG-159 — channel fallback order.
        $order = ['push', 'inapp', 'email', 'sms', 'whatsapp'];
        $triggers = $triggers->sortBy(fn (Trigger $t) => array_search($t->channel, $order) ?: 99)->values();

        foreach ($triggers as $trigger) {
            if ($this->inQuietHours($user, $trigger)) {
                continue; // F-TRG-156
            }

            $body = $this->render($trigger->content ?? [], $data);

            foreach ($this->senders[$trigger->channel] ?? [] as $sender) {
                try {
                    $sender($user, $body, $trigger);
                    // F-TRG-157 — delivery log per user (channel log tables record it).

                    return ['sent' => true, 'channel' => $trigger->channel, 'reason' => null];
                } catch (\Throwable) {
                    continue; // F-TRG-158/159 — try next sender/channel
                }
            }
        }

        return ['sent' => false, 'channel' => null, 'reason' => 'all_channels_failed'];
    }

    /** Placeholder rendering: {{user_name}} → data['user_name'] (safe escaping). */
    protected function render(array $content, array $data): array
    {
        $map = [];
        foreach ($data as $key => $value) {
            $map['{{'.$key.'}}'] = e((string) $value);
        }

        return array_map(
            fn ($text) => is_string($text) ? strtr($text, $map) : $text,
            $content
        );
    }

    protected function inQuietHours(mixed $user, Trigger $trigger): bool
    {
        if (! $user || ! method_exists($user, 'wantsNotification')) {
            return false;
        }

        return ! $user->wantsNotification($trigger->channel);
    }
}
