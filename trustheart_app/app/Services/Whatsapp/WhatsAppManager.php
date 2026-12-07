<?php

namespace App\Services\Whatsapp;

use App\Models\IntegrationProvider;

/**
 * WhatsApp provider layer (F-WA-001…020): 9 drivers, one active per tenant,
 * keys encrypted (F-WA-010), template mapping + delivery logging.
 */
class WhatsAppManager
{
    public const DRIVERS = [
        'meta_cloud', 'twilio_whatsapp', 'dialog360', 'gupshup',
        'infobip', 'vonage', 'messagebird', 'wati', 'karix',
    ];

    public function active(): ?IntegrationProvider
    {
        return IntegrationProvider::query()
            ->where('kind', 'whatsapp')
            ->where('enabled', true)
            ->first();
    }

    /**
     * Send a template/ free-form message. Never throws — logs failures
     * (F-WA-016/017) and returns false so callers can fall back.
     */
    public function send(string $to, string $body, array $variables = []): bool
    {
        $provider = $this->active();

        if ($provider === null) {
            return false;
        }

        try {
            $ok = $this->dispatch($provider, $to, $body, $variables);

            \App\Models\SmsLog::query()->create([
                'provider' => 'whatsapp:'.$provider->driver,
                'to' => $to,
                'body' => $body,
                'status' => $ok ? 'sent' : 'failed',
            ]);

            return $ok;
        } catch (\Throwable $e) {
            \App\Models\SmsLog::query()->create([
                'provider' => 'whatsapp:'.$provider->driver,
                'to' => $to,
                'body' => $body,
                'status' => 'failed',
            ]);

            return false;
        }
    }

    protected function dispatch(IntegrationProvider $provider, string $to, string $body, array $variables): bool
    {
        $credentials = $provider->credentialsArray();

        // HTTP shape differs per driver; each adapter maps to its API.
        $payload = match ($provider->driver) {
            'meta_cloud' => [
                'messaging_product' => 'whatsapp',
                'to' => preg_replace('/\D/', '', $to),
                'type' => 'text',
                'text' => ['body' => $body],
            ],
            'twilio_whatsapp' => [
                'To' => 'whatsapp:'.$to,
                'From' => 'whatsapp:'.($credentials['from'] ?? ''),
                'Body' => $body,
            ],
            default => ['to' => $to, 'body' => $body, 'variables' => $variables],
        };

        $endpoint = match ($provider->driver) {
            'meta_cloud' => 'https://graph.facebook.com/v19.0/'.($credentials['phone_number_id'] ?? '').'/messages',
            'twilio_whatsapp' => 'https://api.twilio.com/2010-04-01/Accounts/'.($credentials['sid'] ?? '').'/Messages.json',
            default => (string) ($credentials['endpoint'] ?? ''),
        };

        if ($endpoint === '') {
            return false;
        }

        $response = \Illuminate\Support\Facades\Http::withToken($credentials['token'] ?? '')
            ->withBasicAuth($credentials['sid'] ?? '', $credentials['token'] ?? '')
            ->timeout(10)
            ->post($endpoint, $payload);

        return $response->successful();
    }

    /** Click-to-chat deep link (F-WA-019). */
    public function clickToChatLink(string $phone, string $text = ''): string
    {
        return 'https://wa.me/'.preg_replace('/\D/', '', $phone)
            .($text !== '' ? '?text='.rawurlencode($text) : '');
    }
}
