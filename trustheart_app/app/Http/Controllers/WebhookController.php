<?php

namespace App\Http\Controllers;

use App\Models\EmailLog;
use App\Models\SmsLog;
use App\Models\WebhookEvent;
use App\Services\Payment\WebhookProcessor;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __construct(protected WebhookProcessor $processor) {}

    public function stripe(Request $request)
    {
        return $this->handle('stripe', $request);
    }

    public function paypal(Request $request)
    {
        return $this->handle('paypal', $request);
    }

    public function mpesa(Request $request)
    {
        return $this->handle('mpesa', $request);
    }

    public function pesapal(Request $request)
    {
        return $this->handle('pesapal', $request);
    }

    public function paystack(Request $request)
    {
        return $this->handle('paystack', $request);
    }

    public function snapcashpay(Request $request)
    {
        return $this->handle('snapcashpay', $request);
    }

    protected function handle(string $gateway, Request $request)
    {
        $result = $this->processor->process($gateway, $request);

        return response()->json($result, ($result['ok'] ?? false) ? 200 : 400);
    }

    /** SMS delivery receipts (DLR). */
    public function smsDlr(Request $request)
    {
        $log = SmsLog::query()
            ->where('provider_message_id', (string) $request->input('messageId', $request->input('id', '')))
            ->first();

        $log?->update([
            'dlr_status' => (string) $request->input('status', 'delivered'),
            'dlr_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    /** Email provider webhooks: opens, clicks, bounces, complaints. */
    public function emailEvents(Request $request)
    {
        $type = (string) $request->input('event', $request->input('type', ''));

        $log = EmailLog::query()
            ->where('provider_message_id', (string) $request->input('messageId', $request->input('id', '')))
            ->first();

        if ($log !== null) {
            match (true) {
                str_contains($type, 'open') => $log->update(['opened_at' => now()]),
                str_contains($type, 'click') => $log->update(['clicked_at' => now()]),
                str_contains($type, 'bounce') => $log->update(['bounced_at' => now()]),
                str_contains($type, 'complain') => $log->update(['complained_at' => now()]),
                str_contains($type, 'unsubscribe') => $log->update(['unsubscribed_at' => now()]),
                default => null,
            };
        }

        return response()->json(['ok' => true]);
    }
}
