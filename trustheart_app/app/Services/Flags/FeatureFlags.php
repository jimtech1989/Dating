<?php

namespace App\Services\Flags;

use App\Models\Setting;
use App\Support\AuditEvents;

/**
 * Runtime feature flags & config knobs (F-FLAG-001…030), backed by `settings`.
 *
 * Flags are deterministic gates checked by middleware/controllers. AI flags
 * delegate to the AiManager kill switches (F-CORE-011/012) so there is one
 * source of truth for "is AI allowed".
 */
class FeatureFlags
{
    /** @var array<string, array{default: bool, label: string}> */
    public const FLAGS = [
        'ai' => ['default' => true, 'label' => 'Global AI toggle (F-FLAG-001)'],
        'payments' => ['default' => true, 'label' => 'Global payments toggle (F-FLAG-002)'],
        'sms' => ['default' => true, 'label' => 'Global SMS toggle (F-FLAG-003)'],
        'email' => ['default' => true, 'label' => 'Global email toggle (F-FLAG-004)'],
        'chat' => ['default' => true, 'label' => 'Global chat toggle (F-FLAG-005)'],
        'verification_enforced' => ['default' => true, 'label' => 'Verification enforcement (F-FLAG-006)'],
        'premium_tier' => ['default' => true, 'label' => 'Premium tier (F-FLAG-008)'],
        'boost' => ['default' => true, 'label' => 'Boost (F-FLAG-009)'],
        'video_calls' => ['default' => false, 'label' => 'Video calls (F-FLAG-010)'],
        'voice_calls' => ['default' => false, 'label' => 'Voice calls (F-FLAG-011)'],
        'stories' => ['default' => false, 'label' => 'Stories (F-FLAG-012)'],
        'posts' => ['default' => false, 'label' => 'Posts (F-FLAG-013)'],
        'referral_program' => ['default' => true, 'label' => 'Referral program (F-FLAG-014)'],
        'experiments' => ['default' => true, 'label' => 'A/B experiments (F-FLAG-015)'],
        'maintenance' => ['default' => false, 'label' => 'Maintenance mode (F-FLAG-016)'],
        'registration_open' => ['default' => true, 'label' => 'Registration open (F-FLAG-017)'],
        'invite_only' => ['default' => false, 'label' => 'Invite-only mode (F-FLAG-018)'],
        'verified_only_mode' => ['default' => false, 'label' => 'Verified-only mode (F-FLAG-019)'],
        'kenya_only' => ['default' => false, 'label' => 'Kenya-only mode (F-FLAG-020)'],
        'diaspora_only' => ['default' => false, 'label' => 'Diaspora-only mode (F-FLAG-021)'],
    ];

    /** @var array<string, mixed> numeric/string config knobs (F-FLAG-022…030) */
    public const KNOBS = [
        'rate_limit_per_minute' => 60,
        'verification_threshold' => 0.85,
        'ai_latency_budget_ms' => 3000,
        'ai_cost_cap_usd_per_user_day' => 2.00,
        'free_message_quota' => 5,
        'credit_consumption_rate' => 1,
        'fx_refresh_interval_minutes' => 60,
        'backup_schedule' => 'daily',
        'provider_fallback_order' => 'ai,sms,email,payment',
    ];

    public function enabled(string $flag): bool
    {
        if ($flag === 'ai') {
            return app(\App\Services\Ai\AiManager::class)->isEnabled();
        }

        $meta = self::FLAGS[$flag] ?? null;

        return $meta === null
            ? false
            : (bool) Setting::read("flag.{$flag}", $meta['default']);
    }

    public function set(string $flag, bool $value, ?\App\Models\User $actor = null): void
    {
        Setting::write("flag.{$flag}", $value ? 1 : 0, 'flags');

        \App\Models\AuditLog::record(AuditEvents::ADMIN_FEATURE_FLAG_TOGGLED, $actor, null, [
            'meta' => ['flag' => $flag, 'value' => $value],
        ]);
    }

    public function knob(string $key): mixed
    {
        return Setting::read("knob.{$key}", self::KNOBS[$key] ?? null);
    }

    /** @return array<string, mixed> */
    public function all(): array
    {
        $out = [];
        foreach (self::FLAGS as $flag => $meta) {
            $out[$flag] = ['enabled' => $this->enabled($flag), 'label' => $meta['label']];
        }

        return $out;
    }
}
