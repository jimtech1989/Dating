<?php

use App\Models\Conversation;
use App\Models\User;
use App\Services\Chat\ChatService;
use App\Services\Fraud\ScamPhraseFilter;

it('flags scam phrases and external links before sending', function () {
    $filter = new ScamPhraseFilter;

    $scam = $filter->scan('Please send me money via western union');
    $link = $filter->scan('Check https://bit.ly/xyz now');
    $clean = $filter->scan('Would you like to grab coffee in Westlands?');

    expect($scam['flagged'])->toBeTrue()
        ->and($scam['matches'])->toContain('send me money')
        ->and($link['flagged'])->toBeTrue()
        ->and($link['external_link'])->toBeTrue()
        ->and($clean['flagged'])->toBeFalse();
});

it('blocks messaging between blocked members', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();

    $a->blocks()->create(['blocked_id' => $b->id]);

    $chat = app(ChatService::class);
    $conversation = $chat->startConversation($a, $b)['conversation'];

    $result = $chat->send($a, $conversation, 'Hello there');

    expect($result['message'])->toBeNull()
        ->and($result['error'])->toContain('cannot message');
});

it('allows a message and records it on the conversation', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();

    $chat = app(ChatService::class);
    $conversation = $chat->startConversation($a, $b)['conversation'];

    $result = $chat->send($a, $conversation, 'Hello! Love your profile.');

    expect($result['error'])->toBeNull()
        ->and($result['message'])->not->toBeNull()
        ->and($conversation->fresh()->last_message_id)->toBe($result['message']->id);
});

it('enforces the free daily message quota', function () {
    $sender = User::factory()->create();
    $recipient = User::factory()->create();

    $chat = app(ChatService::class);
    $conversation = $chat->startConversation($sender, $recipient)['conversation'];

    // Exhaust the free quota.
    for ($i = 0; $i < $sender->dailyMessageQuota(); $i++) {
        $chat->send($sender, $conversation, "Message {$i}");
    }

    $result = $chat->send($sender, $conversation, 'One too many');

    expect($result['message'])->toBeNull()
        ->and($result['error'])->toContain('Daily free messages');
});
