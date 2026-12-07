<?php

namespace Tests\Fixtures;

use App\Enums\PackageType;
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
use App\Models\Purchase;
use App\Models\Story;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Verification;
use App\Models\Wallet;
use App\Models\WalletEntry;

/**
 * Mira fixture set — deterministic, realistic test data for the whole
 * platform. Every persona has fixed identity fields (emails on the reserved
 * `mira.test` domain, fixed names/dob/phones) so tests are reproducible:
 *
 *   alice  — verified subscriber, matched with bob (active subscription)
 *   bob    — matched with alice, wallet holder, message author
 *   carol  — unverified, sparse profile (profile-strength tests)
 *   david  — banned (enforcement tests)
 *   erin   — shadow-banned (trust & safety tests)
 *   farida — support: one SLA-breaching ticket + one resolved ticket
 *   grace  — verification pending + open appeal
 *   host   — event host with published event
 *
 * Usage (Pest):
 *   $mira = \Tests\Fixtures\MiraFixtureSet::install();
 *   expect($mira->user('alice')->email_verified_at)->not->toBeNull();
 */
class MiraFixtureSet
{
    public const PERSONAS = [
        'alice', 'bob', 'carol', 'david', 'erin', 'farida', 'grace', 'host',
    ];

    /** Build the full fixture ecosystem. Idempotent per test (RefreshDatabase). */
    public static function install(): MiraFixtureBag
    {
        $bag = new MiraFixtureBag();

        // --- Packages (transparent pricing, KES base) ----------------------
        $bag->package = Package::factory()->create([
            'name' => 'Monthly (Mira fixture)',
            'slug' => 'mira-monthly',
            'type' => PackageType::MonthPass,
            'duration_days' => 30,
            'price_kes' => 2200,
            'credits' => 100,
        ]);

        // --- Personas (fixed identities) ----------------------------------
        foreach (self::personaDefinitions() as $key => $attrs) {
            $bag->users[$key] = User::factory()->create($attrs);
        }

        // --- Profiles -----------------------------------------------------
        $bag->profiles['alice'] = Profile::factory()->complete()->create(['user_id' => $bag->users['alice']->id]);
        $bag->profiles['bob'] = Profile::factory()->complete()->create([
            'user_id' => $bag->users['bob']->id,
            'headline' => 'Chef, runner, believer in second chances',
        ]);
        $bag->profiles['carol'] = Profile::factory()->sparse()->create(['user_id' => $bag->users['carol']->id]);

        // --- Match: alice ↔ bob (mutual likes) ----------------------------
        $bag->like = Like::factory()->matched()->create([
            'liker_id' => $bag->users['alice']->id,
            'liked_id' => $bag->users['bob']->id,
        ]);
        Like::factory()->matched()->create([
            'liker_id' => $bag->users['bob']->id,
            'liked_id' => $bag->users['alice']->id,
        ]);

        // --- Conversation + messages (one flagged for moderation) ---------
        $bag->conversation = Conversation::factory()->create([
            'initiator_id' => $bag->users['alice']->id,
            'recipient_id' => $bag->users['bob']->id,
        ]);

        $bag->messages = collect([
            Message::factory()->create([
                'conversation_id' => $bag->conversation->id,
                'sender_id' => $bag->users['alice']->id,
                'body' => 'Hi Bob — your jollof rice photo sold me. How was your weekend?',
                'sent_at' => now()->subDays(2),
            ]),
            Message::factory()->create([
                'conversation_id' => $bag->conversation->id,
                'sender_id' => $bag->users['bob']->id,
                'body' => 'It was great — long run on Saturday. Are you free for coffee this week?',
                'sent_at' => now()->subDays(2)->addHour(),
            ]),
            Message::factory()->flagged()->unread()->create([
                'conversation_id' => $bag->conversation->id,
                'sender_id' => $bag->users['david']->id,
                'body' => 'Visit http://scam.example/claim now for a prize!',
                'sent_at' => now()->subDay(),
            ]),
        ]);

        // --- Commerce: purchase → transaction → subscription ---------------
        $bag->purchase = Purchase::factory()->create([
            'user_id' => $bag->users['alice']->id,
            'package_id' => $bag->package->id,
            'idempotency_key' => 'mira-purchase-alice-1',
        ]);

        $bag->transaction = Transaction::factory()->create([
            'purchase_id' => $bag->purchase->id,
            'user_id' => $bag->users['alice']->id,
            'idempotency_key' => 'mira-txn-alice-1',
            'gateway_reference' => 'ch_mira_alice_1',
        ]);

        $bag->subscription = Subscription::factory()->create([
            'user_id' => $bag->users['alice']->id,
            'package_id' => $bag->package->id,
        ]);

        // --- Trust & safety ----------------------------------------------
        $bag->verification = Verification::factory()->create(['user_id' => $bag->users['alice']->id]);
        Verification::factory()->pending()->create(['user_id' => $bag->users['grace']->id]);
        Verification::factory()->rejected()->create(['user_id' => $bag->users['carol']->id]);

        $bag->appeal = Appeal::factory()->create(['user_id' => $bag->users['grace']->id]);
        Appeal::factory()->resolved()->create(['user_id' => $bag->users['erin']->id]);

        // --- Support: one SLA-breaching + one resolved --------------------
        $bag->tickets = collect([
            SupportTicket::factory()->breachingSla()->create([
                'user_id' => $bag->users['farida']->id,
                'subject' => 'M-Pesa payment deducted but no credits added',
            ]),
            SupportTicket::factory()->resolved()->create([
                'user_id' => $bag->users['farida']->id,
                'subject' => 'How do I pause my profile?',
            ]),
        ]);
        SupportMessage::query()->create([
            'support_ticket_id' => $bag->tickets[1]->id,
            'author_id' => null,
            'from_staff' => true,
            'body' => 'You can pause any time from Settings → Privacy. Welcome back whenever you are ready.',
        ]);

        // --- Events -------------------------------------------------------
        $bag->event = Event::factory()->create([
            'host_id' => $bag->users['host']->id,
            'title' => 'Mira Singles Mixer — Nairobi',
            'city' => 'Nairobi',
            'country' => 'KE',
            'status' => 'published',
            'capacity' => 2,
        ]);
        $bag->rsvp = EventRsvp::query()->create([
            'event_id' => $bag->event->id,
            'user_id' => $bag->users['carol']->id,
            'status' => 'going',
        ]);

        // --- Wallet + ledger ---------------------------------------------
        $bag->wallet = Wallet::query()->create([
            'user_id' => $bag->users['bob']->id,
            'currency' => 'KES',
            'balance_credits' => 500,
        ]);
        WalletEntry::query()->create([
            'wallet_id' => $bag->wallet->id,
            'amount' => 600,
            'type' => 'purchase',
            'reference' => 'mira-wallet-bob-1',
            'description' => 'Credit bundle purchase',
        ]);
        WalletEntry::query()->create([
            'wallet_id' => $bag->wallet->id,
            'amount' => -100,
            'type' => 'gift_purchase',
            'reference' => 'mira-wallet-bob-2',
            'description' => 'Gift for alice',
        ]);

        // --- Gifting ------------------------------------------------------
        $bag->gift = Gift::query()->create([
            'name' => 'Mira Rose',
            'category' => 'flowers',
            'price_credits' => 100,
            'active' => true,
        ]);
        $bag->giftSend = GiftSend::query()->create([
            'gift_id' => $bag->gift->id,
            'sender_id' => $bag->users['bob']->id,
            'recipient_id' => $bag->users['alice']->id,
            'message' => 'For a lovely first conversation.',
            'status' => 'delivered',
            'reference' => 'mira-gift-1',
        ]);

        // --- Loyalty ------------------------------------------------------
        $bag->loyaltyEntries = collect([
            LoyaltyLedger::query()->create([
                'user_id' => $bag->users['alice']->id,
                'points' => 500,
                'type' => 'purchase',
                'reference' => 'mira-loyalty-alice-1',
                'expires_at' => now()->addYear(),
            ]),
            LoyaltyLedger::query()->create([
                'user_id' => $bag->users['alice']->id,
                'points' => 50,
                'type' => 'daily_checkin',
                'reference' => 'mira-loyalty-alice-2',
                'expires_at' => now()->addYear(),
            ]),
        ]);

        // --- Moderation case on david's scam message ----------------------
        $bag->moderationCase = ModerationCase::query()->create([
            'subject_type' => Message::class,
            'subject_id' => $bag->messages[2]->id,
            'reporter_id' => $bag->users['alice']->id,
            'category' => 'scam',
            'severity' => 'high',
            'status' => 'open',
        ]);

        // --- Story --------------------------------------------------------
        $bag->story = Story::query()->create([
            'user_id' => $bag->users['alice']->id,
            'type' => 'text',
            'body' => 'First mixer tonight — wish me luck!',
            'audience' => 'matches',
            'expires_at' => now()->addDay(),
            'published_at' => now(),
        ]);

        return $bag;
    }

    /** Fixed identity attributes per persona (deterministic across runs). */
    private static function personaDefinitions(): array
    {
        $base = fn (string $key, array $over) => array_merge([
            'name' => ucfirst($key).' Mira',
            'email' => $key.'@mira.test',
            'password' => 'MiraFixture!2026#',
            'phone' => '+2547'.str_pad((string) crc32($key), 7, '0', STR_PAD_LEFT),
            'dob' => '1995-06-15',
            'gender' => 'woman',
            'orientation' => 'straight',
            'country' => 'KE',
            'city' => 'Nairobi',
            'locale' => 'en',
            'currency' => 'KES',
            'referral_code' => strtoupper(substr($key, 0, 4)).'2026',
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
        ], $over);

        return [
            'alice' => $base('alice', ['name' => 'Alice Mira', 'dob' => '1993-04-11']),
            'bob' => $base('bob', ['name' => 'Bob Mira', 'gender' => 'man', 'dob' => '1991-09-02']),
            'carol' => $base('carol', ['name' => 'Carol Mira', 'email_verified_at' => null, 'phone_verified_at' => null, 'dob' => '1998-12-01']),
            'david' => $base('david', ['name' => 'David Mira', 'gender' => 'man', 'is_banned' => true, 'banned_at' => now(), 'ban_reason' => 'Scam links in messages (Mira fixture)']),
            'erin' => $base('erin', ['name' => 'Erin Mira', 'shadow_banned_at' => now()->subDay()]),
            'farida' => $base('farida', ['name' => 'Farida Mira', 'dob' => '1996-03-20']),
            'grace' => $base('grace', ['name' => 'Grace Mira', 'dob' => '1994-07-30']),
            'host' => $base('host', ['name' => 'Host Mira', 'gender' => 'man', 'dob' => '1990-01-25']),
        ];
    }
}
