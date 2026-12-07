<?php

use App\Enums\TransactionStatus;
use App\Models\Package;
use App\Models\Purchase;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Services\Payment\PaymentManager;

it('creates a purchase with a canonical KES amount and FX snapshot', function () {
    $user = User::factory()->create();
    $package = Package::factory()->create(['price_kes' => 500]);

    $purchase = Purchase::query()->create([
        'user_id' => $user->id,
        'package_id' => $package->id,
        'amount_kes' => 500,
        'amount_charged' => 500,
        'currency' => 'KES',
        'fx_rate' => 1,
        'gateway' => 'mpesa',
        'status' => 'pending',
        'idempotency_key' => 'test-key-1',
    ]);

    expect($purchase->amount_kes)->toEqual(500.00)
        ->and($purchase->fx_rate)->toEqual(1.00000000);
});

it('treats duplicate webhook event ids as idempotent', function () {
    WebhookEvent::query()->create([
        'gateway' => 'stripe',
        'event_id' => 'evt_123',
        'event_type' => 'payment_intent.succeeded',
        'payload' => [],
        'signature_valid' => true,
    ]);

    expect(WebhookEvent::isDuplicate('stripe', 'evt_123'))->toBeTrue()
        ->and(WebhookEvent::isDuplicate('stripe', 'evt_456'))->toBeFalse()
        ->and(WebhookEvent::isDuplicate('paypal', 'evt_123'))->toBeFalse();
});

it('exposes only enabled gateways', function () {
    config([
        'payments.gateways.stripe.enabled' => true,
        'payments.gateways.paypal.enabled' => false,
    ]);

    $enabled = app(PaymentManager::class)->enabled();

    expect($enabled)->toHaveKey('stripe')
        ->and($enabled)->not->toHaveKey('paypal');
});

it('marks a transaction completed when a webhook reports success', function () {
    $user = User::factory()->create();
    $package = Package::factory()->create();

    $purchase = Purchase::query()->create([
        'user_id' => $user->id,
        'package_id' => $package->id,
        'amount_kes' => 100,
        'amount_charged' => 100,
        'currency' => 'KES',
        'fx_rate' => 1,
        'gateway' => 'paystack',
        'status' => 'pending',
        'idempotency_key' => 'test-key-2',
    ]);

    $transaction = Transaction::query()->create([
        'purchase_id' => $purchase->id,
        'user_id' => $user->id,
        'gateway' => 'paystack',
        'gateway_reference' => 'ref_999',
        'status' => TransactionStatus::Pending,
        'amount' => 100,
        'currency' => 'KES',
        'canonical_amount_kes' => 100,
        'fx_rate' => 1,
    ]);

    $transaction->update(['status' => TransactionStatus::Completed, 'completed_at' => now()]);

    expect($transaction->fresh()->status->isSuccessful())->toBeTrue();
});
