<?php

namespace Tests\Fixtures;

use App\Models\Appeal;
use App\Models\Conversation;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Gift;
use App\Models\GiftSend;
use App\Models\Like;
use App\Models\LoyaltyLedger;
use App\Models\Message;
use App\Models\ModerationCase;
use App\Models\Package;
use App\Models\Profile;
use App\Models\Story;
use App\Models\SupportTicket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Verification;
use App\Models\Wallet;

/**
 * Mira fixture bag — typed references to every entity installed by
 * MiraFixtureSet::install(). Tests assert against these known objects
 * instead of querying around anonymous factory data.
 */
class MiraFixtureBag
{
    /** @var array<string, User> keyed persona users */
    public array $users = [];

    /** @var array<string, Profile> keyed persona profiles */
    public array $profiles = [];

    public Package $package;
    public Conversation $conversation;
    /** @var \Illuminate\Database\Eloquent\Collection<int, Message> */
    public $messages;
    public Like $like;
    public Transaction $transaction;
    public \App\Models\Purchase $purchase;
    public \App\Models\Subscription $subscription;
    public Verification $verification;
    public Appeal $appeal;
    /** @var \Illuminate\Database\Eloquent\Collection<int, SupportTicket> */
    public $tickets;
    public Event $event;
    public EventRsvp $rsvp;
    public Wallet $wallet;
    public Gift $gift;
    public GiftSend $giftSend;
    /** @var \Illuminate\Database\Eloquent\Collection<int, LoyaltyLedger> */
    public $loyaltyEntries;
    public ModerationCase $moderationCase;
    public Story $story;

    public function user(string $persona): User
    {
        return $this->users[$persona];
    }
}
