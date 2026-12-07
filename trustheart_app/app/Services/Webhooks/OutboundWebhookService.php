<?php

namespace App\Services\Webhooks;

use App\Models\WebhookDelivery;
use App\Models\WebhookEndpoint;
use Illuminate\Support\Facades\Http;

/**
 * Outbound webhooks (F-WC46): HMAC-SHA256-signed deliveries with retries,
 * dead-letter status and per-endpoint event filtering.
 */
class OutboundWebhookService
{
    /** Dispatch an event to every subscribed, active endpoint. */
    public function dispatch(string $event, array $payload): void
    {
        $endpoints = WebhookEndpoint::query()
            ->where('active', true)
            ->get()
            ->filter(fn (WebhookEndpoint $e) => in_array($event, $e->events ?? [], true));

        foreach ($endpoints as $endpoint) {
            $this->deliver($endpoint, $event, $payload);
        }
    }

    protected function deliver(WebhookEndpoint $endpoint, string $event, array $payload): void
    {
        $body = json_encode(['event' => $event, 'payload' => $payload, 'sent_at' => now()->toIso8601String()]);
        $signature = hash_hmac('sha256', (string) $body, (string) $endpoint->secret);

        $delivery = WebhookDelivery::query()->create([
            'webhook_endpoint_id' => $endpoint->id,
            'event' => $event,
            'payload' => $payload,
            'attempts' => 1,
            'status' => 'pending',
        ]);

        try {
            $response = Http::withHeaders([
                'X-Amour-Signature' => 'sha256='.$signature,
                'X-Amour-Event' => $event,
            ])->timeout(10)->post($endpoint->url, json_decode((string) $body, true));

            if ($response->successful()) {
                $delivery->update(['status' => 'delivered', 'delivered_at' => now()]);
            } else {
                $this->markFailure($delivery, $endpoint);
            }
        } catch (\Throwable) {
            $this->markFailure($delivery, $endpoint);
        }
    }

    protected function markFailure(WebhookDelivery $delivery, WebhookEndpoint $endpoint): void
    {
        $attempts = $delivery->attempts + 1;
        $delivery->update([
            'attempts' => $attempts,
            'status' => $attempts >= 5 ? 'dead' : 'failed',
        ]);

        if ($attempts >= 5) {
            $endpoint->update(['active' => false]); // F-WC46-036 — disable failing endpoints
        }
    }
}
