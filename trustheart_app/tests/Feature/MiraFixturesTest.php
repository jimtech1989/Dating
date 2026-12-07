<?php

use App\Models\Appeal;
use App\Models\Message;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Verification;
use App\Models\WalletEntry;
use Tests\Fixtures\MiraFixtureSet;

/*
 * Mira fixtures regression suite — proves the deterministic fixture set
 * installs cleanly and every documented invariant holds. Any test in the
 * project can build on MiraFixtureSet::install() for known, realistic data.
 */

it('installs the full Mira fixture set with all personas', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->users)->toHaveCount(8)
        ->and($mira->users)->toHaveKeys(MiraFixtureSet::PERSONAS)
        ->and($mira->user('alice')->email)->toBe('alice@mira.test')
        ->and($mira->user('bob')->email)->toBe('bob@mira.test');
});

it('gives every persona a deterministic identity', function () {
    $mira = MiraFixtureSet::install();

    foreach (MiraFixtureSet::PERSONAS as $persona) {
        expect($mira->user($persona)->email)->toBe($persona.'@mira.test')
            ->and($mira->user($persona)->country)->toBe('KE');
    }
});

it('marks alice as verified and david as banned', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->user('alice')->email_verified_at)->not->toBeNull()
        ->and(Verification::query()->where('user_id', $mira->user('alice')->id)->where('status', 'approved')->exists())->toBeTrue()
        ->and($mira->user('david')->is_banned)->toBeTrue()
        ->and($mira->user('david')->ban_reason)->toContain('Scam');
});

it('marks erin as shadow-banned and carol as unverified', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->user('erin')->shadow_banned_at)->not->toBeNull()
        ->and($mira->user('carol')->email_verified_at)->toBeNull()
        ->and($mira->profiles['carol']->completeness)->toBeLessThan(50);
});

it('creates a mutual match and conversation between alice and bob', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->like->matched_at)->not->toBeNull()
        ->and($mira->conversation->initiator_id)->toBe($mira->user('alice')->id)
        ->and($mira->conversation->recipient_id)->toBe($mira->user('bob')->id)
        ->and($mira->messages)->toHaveCount(3);
});

it('flags the scam message but never deletes it (F-CHAT5 retention)', function () {
    $mira = MiraFixtureSet::install();
    $flagged = $mira->messages[2];

    expect($flagged->scam_flagged)->toBeTrue()
        ->and($flagged->moderation_flags['rules']['external_link'])->toBeTrue();

    // Forever-retention guard: model deletion must not remove the row.
    $flagged->delete();
    expect(Message::query()->whereKey($flagged->id)->exists())->toBeTrue();
});

it('links purchase, transaction and active subscription for alice', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->transaction->status)->toBe(\App\Enums\TransactionStatus::Completed)
        ->and($mira->transaction->purchase_id)->toBe($mira->purchase->id)
        ->and($mira->subscription->status)->toBe('active')
        ->and($mira->subscription->user_id)->toBe($mira->user('alice')->id)
        ->and($mira->transaction->idempotency_key)->toBe('mira-txn-alice-1');
});

it('opens one SLA-breaching and one resolved support ticket for farida', function () {
    $mira = MiraFixtureSet::install();

    $breaching = SupportTicket::query()
        ->where('user_id', $mira->user('farida')->id)
        ->whereNull('first_response_at')
        ->where('created_at', '<', now()->subHours(4))
        ->count();

    expect($breaching)->toBe(1)
        ->and($mira->tickets->where('status', 'resolved'))->toHaveCount(1);
});

it('keeps grace on verification review with an open appeal', function () {
    $mira = MiraFixtureSet::install();

    expect(Verification::query()->where('user_id', $mira->user('grace')->id)->where('status', 'in_review')->exists())->toBeTrue()
        ->and($mira->appeal->status)->toBe('open');
});

it('balances bob wallet against its append-only ledger', function () {
    $mira = MiraFixtureSet::install();

    $ledgerSum = WalletEntry::query()->where('wallet_id', $mira->wallet->id)->sum('amount');

    expect((int) $ledgerSum)->toBe($mira->wallet->balance_credits)
        ->toBe(500);
});

it('delivers the gift from bob to alice with an idempotent reference', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->giftSend->status)->toBe('delivered')
        ->and($mira->giftSend->reference)->toBe('mira-gift-1')
        ->and($mira->gift->price_credits)->toBe(100);
});

it('enforces event capacity via RSVPs', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->event->hasCapacity())->toBeTrue();

    \App\Models\EventRsvp::query()->create([
        'event_id' => $mira->event->id,
        'user_id' => $mira->user('bob')->id,
        'status' => 'going',
    ]);

    // capacity=2, now 2 going → full
    expect($mira->event->hasCapacity())->toBeFalse();
});

it('opens a moderation case against the david scam message', function () {
    $mira = MiraFixtureSet::install();

    expect($mira->moderationCase->status)->toBe('open')
        ->and($mira->moderationCase->category)->toBe('scam')
        ->and($mira->moderationCase->subject_id)->toBe($mira->messages[2]->id);
});

it('accrues honest loyalty points for alice', function () {
    $mira = MiraFixtureSet::install();
    $service = new \App\Services\Loyalty\LoyaltyService();

    expect($service->balance($mira->user('alice')))->toBe(550)
        ->and($mira->loyaltyEntries)->toHaveCount(2);
});

it('exposes factory states for standalone use', function () {
    expect(User::factory()->unverified()->create()->email_verified_at)->toBeNull()
        ->and(User::factory()->banned()->create()->is_banned)->toBeTrue()
        ->and(User::factory()->shadowBanned()->create()->shadow_banned_at)->not->toBeNull();
});

it('scores profile strength deterministically from fixtures', function () {
    $mira = MiraFixtureSet::install();
    $insights = new \App\Services\Insights\MemberInsightsService();

    $alice = $insights->profileStrength($mira->user('alice'));
    $carol = $insights->profileStrength($mira->user('carol'));

    expect($alice['score'])->toBeGreaterThan($carol['score'])
        ->and($alice['factors'])->toHaveKey('verified');
});
