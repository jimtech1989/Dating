<?php

namespace App\Services\Payment;

use App\Enums\TransactionStatus;
use App\Models\AuditLog;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\WebhookEvent;
use App\Services\Billing\CreditLedgerService;
use App\Services\Payment\Exceptions\GatewayException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Idempotent webhook ingestion shared by all gateways:
 *  1. store the raw event (unique per gateway+event_id),
 *  2. verify signature via the gateway driver,
 *  3. reconcile the transaction and fulfil the purchase exactly once.
 */
class WebhookProcessor
{
    public function __construct(
        protected PaymentManager $payments,
        protected CreditLedgerService $credits,
    ) {}

    public function process(string $gateway, Request $request): array
    {
        try {
            $result = $this->payments->driver($gateway)->handleWebhook($request);
        } catch (GatewayException $e) {
            Log::warning('Webhook signature rejected', ['gateway' => $gateway, 'error' => $e->getMessage()]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }

        if (WebhookEvent::isDuplicate($gateway, $result->eventId)) {
            return ['ok' => true, 'duplicate' => true];
        }

        DB::transaction(function () use ($gateway, $result, $request) {
            WebhookEvent::query()->create([
                'gateway' => $gateway,
                'event_id' => $result->eventId,
                'event_type' => $result->type,
                'payload' => $result->raw ?: $request->all(),
                'signature_valid' => true,
                'processed_at' => now(),
                'attempts' => 1,
            ]);

            $transaction = Transaction::query()
                ->where('gateway', $gateway)
                ->where('gateway_reference', $result->gatewayReference)
                ->latest()
                ->first();

            if ($transaction === null) {
                return;
            }

            $transaction->update([
                'status' => $result->status,
                'gateway_response' => array_merge((array) $transaction->gateway_response, ['webhook' => $result->raw]),
                'completed_at' => $result->status->isSuccessful() ? now() : $transaction->completed_at,
            ]);

            if ($result->status->isSuccessful()) {
                $this->fulfil($transaction);
            }

            AuditLog::record('webhook.processed', null, $transaction, [
                'meta' => ['gateway' => $gateway, 'event' => $result->type, 'event_id' => $result->eventId],
            ]);
        });

        return ['ok' => true];
    }

    protected function fulfil(Transaction $transaction): void
    {
        $purchase = $transaction->purchase;

        if ($purchase === null || $purchase->status === 'completed') {
            return; // idempotent fulfilment
        }

        $purchase->update(['status' => 'completed']);

        $package = $purchase->package;

        if ($package === null) {
            return;
        }

        // Grant credits / activate pass / start subscription depending on type.
        if ($package->credits > 0) {
            $this->credits->add(
                user: $purchase->user,
                delta: $package->credits,
                reason: 'purchase:'.($package->slug ?? $package->id),
                reference: $purchase
            );
        }

        if ($package->duration_days > 0 && $package->type->value !== 'credits') {
            // Extend access window (pass / boost / who-liked-you unlock).
            $purchase->user->forceFill(['onboarding_step' => $purchase->user->onboarding_step])->save();

            DB::table('subscriptions')->updateOrInsert(
                ['user_id' => $purchase->user_id, 'package_id' => $package->id],
                [
                    'gateway' => $transaction->gateway,
                    'gateway_subscription_id' => $transaction->gateway_reference,
                    'status' => 'active',
                    'renews_at' => now()->addDays($package->duration_days),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
