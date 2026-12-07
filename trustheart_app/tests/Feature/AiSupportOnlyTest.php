<?php

/*
|--------------------------------------------------------------------------
| "AI as Support Only" — Part 2, F-CORE / F-QA acceptance tests.
|
| The site must be fully functional with every AI provider disabled
| (F-CORE-029): kill switches (F-CORE-011/012), AI failure never blocks a
| flow (F-CORE-013), rules are the primary moderation layer (F-CORE-007/019),
| matching is rule-based (F-CORE-004), and verification decisions fall back
| to the manual review queue (F-VER2-017) — never silent approval.
*/

use App\Models\Setting;
use App\Models\User;
use App\Services\Ai\AiManager;
use App\Services\Chat\MessageGate;
use App\Services\Fraud\ScamPhraseFilter;
use App\Services\Matching\MatchScoreService;
use App\Services\Safety\SafetyRulesEngine;
use App\Services\Translation\TranslationService;

function aiOff(): void
{
    Setting::write('ai.enabled', false, 'ai');
}

it('honours the global AI kill switch (F-CORE-011)', function () {
    aiOff();

    $ai = app(AiManager::class);

    expect($ai->isEnabled())->toBeFalse();

    $result = $ai->call('moderate', ['text' => 'hello']);

    expect($result['ok'])->toBeFalse()
        ->and($result['degraded'] ?? false)->toBeTrue()
        ->and($result['provider'] ?? null)->toBe('none');
});

it('honours per-provider kill switches (F-CORE-012)', function () {
    Setting::write('ai.provider.openai.enabled', false, 'ai');

    expect(app(AiManager::class)->isProviderEnabled('openai'))->toBeFalse()
        ->and(app(AiManager::class)->isProviderEnabled('anthropic'))->toBeTrue();
});

it('reports a degradation notice for admins when AI is off (F-CORE-025)', function () {
    aiOff();

    expect(app(AiManager::class)->degradationNotice())->not->toBeNull();
});

it('detects scam phrases with rules only, no AI required (F-CORE-007/019)', function () {
    aiOff();

    $filter = app(ScamPhraseFilter::class);
    $engine = app(SafetyRulesEngine::class);

    $hit = $filter->scan('Send me money via M-Pesa please, my love');

    expect($hit['flagged'])->toBeTrue()
        ->and($hit['matches'])->not->toBeEmpty();

    $inspection = $engine->scan('I need money urgently — western union works');

    expect($inspection['flagged'])->toBeTrue()
        ->and($inspection['score'])->toBeGreaterThan(0)
        ->and($inspection['categories'])->toContain('money');

    expect($filter->scan('Your smile made my day')->flagged)->toBeFalse();
});

it('scores matches with the deterministic rule scorer (F-CORE-004)', function () {
    aiOff();

    $viewer = User::factory()->create();
    $candidate = User::factory()->create();

    $viewer->profile()->create([
        'display_name' => 'Viewer',
        'dob' => now()->subYears(28),
        'interests' => ['music', 'travel'],
        'languages' => ['en', 'sw'],
    ]);
    $candidate->profile()->create([
        'display_name' => 'Candidate',
        'dob' => now()->subYears(26),
        'interests' => ['music', 'cooking'],
        'languages' => ['sw'],
    ]);

    $result = app(MatchScoreService::class)->score($viewer, $candidate);

    expect($result['score'])->toBeGreaterThan(0)
        ->and($result['reasons'])->not->toBeEmpty();
});

it('enforces the message gate and warns without AI (F-CORE-013)', function () {
    aiOff();

    $sender = User::factory()->create();
    $recipient = User::factory()->create();

    $conversation = $sender->conversations()->create(['type' => 'direct']);
    $conversation->participants()->attach([$sender->id, $recipient->id]);

    $gate = app(MessageGate::class);

    // Scam phrase → allowed with a deterministic warning (never blocked by AI).
    $decision = $gate->check($sender, $conversation, 'Send me money now via wire transfer');

    expect($decision['allowed'])->toBeTrue()
        ->and($decision['warning'])->not->toBeNull()
        ->and(data_get($decision, 'flags.rules.categories'))->not->toBeEmpty();

    // Benign message → clean pass.
    $clean = $gate->check($sender, $conversation, 'Hi! How is your day going?');

    expect($clean['allowed'])->toBeTrue()
        ->and($clean['warning'])->toBeNull();
});

it('returns null translation when AI is unavailable, original preserved (F-CORE-020)', function () {
    aiOff();

    $sender = User::factory()->create();
    $conversation = $sender->conversations()->create(['type' => 'direct']);
    $conversation->participants()->attach($sender->id);

    $message = $conversation->messages()->create([
        'sender_id' => $sender->id,
        'type' => 'text',
        'body' => 'Habari yako',
    ]);

    $translation = app(TranslationService::class)->translate($message, 'en');

    expect($translation)->toBeNull()
        ->and($message->fresh()->body)->toBe('Habari yako');
});

it('enforces the per-user AI cost ceiling (F-CORE-023)', function () {
    $user = User::factory()->create();
    $ai = app(AiManager::class);

    expect($ai->userCostExceeded($user->id))->toBeFalse();

    Setting::write('ai.cost_ceiling_usd_per_user_day', 0.0, 'ai');

    expect($ai->userCostExceeded($user->id))->toBeTrue();
});

it('sanitises AI output before display (F-CORE-027)', function () {
    $clean = app(AiManager::class)->sanitize('<script>alert(1)</script> hello [b]bold[/b]');

    expect($clean)->not->toContain('<script>')
        ->and($clean)->toContain('hello');
});

it('routes a liveness attempt to manual review when AI is down (F-VER2-017)', function () {
    aiOff();

    $user = User::factory()->create();

    // Smooth, natural head sweep satisfying the deterministic challenge
    // checks (left/right/up/down) with varying velocity (replay guard).
    $frames = [];
    $yaw = -25.0;
    $pitch = -20.0;
    for ($i = 0; $i < 20; $i++) {
        $yaw += 2.0 + ($i % 3) * 0.7;
        $pitch += 2.2 + ($i % 2) * 0.5;
        $frames[] = ['t' => $i * 0.1, 'yaw' => $yaw, 'pitch' => $pitch, 'quality' => 0.9];
    }

    $result = app(\App\Services\Verification\FaceVerificationService::class)
        ->processAttempt($user, $frames, ['left', 'right', 'up', 'down'], 'profile-photo-b64', 'capture-b64');

    expect($result['status'])->toBe('in_review')
        ->and($result['verification'])->not->toBeNull()
        ->and($result['verification']->status->value)->toBe('in_review');
});
