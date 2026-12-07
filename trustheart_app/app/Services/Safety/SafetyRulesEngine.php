<?php

namespace App\Services\Safety;

use App\Models\AuditLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Deterministic, configurable safety rules engine (F-SAFE2-001…004).
 *
 * Rules are regex/keyword lists per category with score weights, stored in
 * `settings` (key: safety.rules) with version history (F-SAFE2-002). This
 * engine is the PRIMARY moderation layer (F-CORE-007 / F-CORE-019) — AI is
 * only an optional second opinion that may raise confidence, never the
 * decision-maker, and the engine works fully with AI disabled.
 */
class SafetyRulesEngine
{
    /** @var array<string, mixed>|null */
    protected ?array $rules = null;

    /** Default rule set — also the config fallback (F-SAFE2-004 categories). */
    public const DEFAULT_RULES = [
        'version' => '2026-01-01',
        'categories' => [
            'money' => [
                'weight' => 40,
                'phrases' => [
                    'send me money', 'western union', 'moneygram', 'wire transfer',
                    'send money', 'send cash', 'pay my', 'bank transfer',
                    'need money urgently', 'stranded', 'customs fee',
                    'mpesa number', 'till number', 'paybill', 'paypal.me',
                ],
                'patterns' => ['/M-?PESA\s*(NUMBER|NO\.?|:)\s*\d/i', '/\b\d{6,}\b(?=.*(?:send|deposit|pay))/i'],
            ],
            'gift_cards' => [
                'weight' => 35,
                'phrases' => ['gift card', 'itunes card', 'steam card', 'amazon card', 'google play card'],
                'patterns' => [],
            ],
            'crypto' => [
                'weight' => 35,
                'phrases' => ['bitcoin wallet', 'crypto investment', 'forex trading', 'investment opportunity', 'trading platform', 'loan offer', 'lottery win', 'inheritance'],
                'patterns' => ['/\b(USDT|BTC|ETH)\b.*\b(wallet|invest|send)\b/i'],
            ],
            'romance_scam' => [
                'weight' => 30,
                'phrases' => ['sugar mummy', 'sugar daddy', 'love you forever baby', 'i love you so much dear', 'god brought you to me', 'my love my heart'],
                'patterns' => [],
            ],
            'sextortion' => [
                'weight' => 50,
                'phrases' => ['nude', 'send nudes', 'explicit photo', 'video call nude', 'whatsapp me +', 'telegram me @'],
                'patterns' => ['/wa\.me\/\d+/i', '/t\.me\/\w+/i'],
            ],
            'external_contact' => [
                'weight' => 15,
                'phrases' => [],
                'patterns' => ['/https?:\/\//i', '/www\./i', '/bit\.ly\//i'],
            ],
        ],
    ];

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return $this->rules ??= (Setting::read('safety.rules') ?? self::DEFAULT_RULES);
    }

    /**
     * Scan text against the rule set (pure rules — no AI involved).
     *
     * @return array{flagged: bool, score: int, categories: list<string>, matches: list<string>, external_link: bool}
     */
    public function scan(?string $text): array
    {
        if (blank($text)) {
            return ['flagged' => false, 'score' => 0, 'categories' => [], 'matches' => [], 'external_link' => false];
        }

        $lower = Str::lower($text);
        $matches = [];
        $categories = [];
        $score = 0;
        $externalLink = false;

        foreach ((array) data_get($this->rules(), 'categories', []) as $category => $rule) {
            $hit = false;

            foreach ((array) ($rule['phrases'] ?? []) as $phrase) {
                if (str_contains($lower, Str::lower($phrase))) {
                    $matches[] = $phrase;
                    $hit = true;
                }
            }

            foreach ((array) ($rule['patterns'] ?? []) as $pattern) {
                if (@preg_match($pattern, $text) === 1) {
                    $matches[] = $pattern;
                    $hit = true;
                }
            }

            if ($hit) {
                $categories[] = $category;
                $score += (int) ($rule['weight'] ?? 25);

                if ($category === 'external_contact') {
                    $externalLink = true;
                }
            }
        }

        return [
            'flagged' => $matches !== [],
            'score' => min(100, $score),
            'categories' => $categories,
            'matches' => array_values(array_unique($matches)),
            'external_link' => $externalLink,
        ];
    }

    /** Rules version hash (F-SAFE2-002). */
    public function version(): string
    {
        return (string) data_get($this->rules(), 'version', sha1(json_encode($this->rules())));
    }

    /**
     * Update rules with history + audit (admin rule editor, F-SAFE2-001/002).
     *
     * @param  array<string, mixed>  $newRules
     */
    public function updateRules(array $newRules, ?User $admin = null): array
    {
        $newRules['version'] = now()->format('Y-m-d-His');

        $history = (array) (Setting::read('safety.rules_history') ?? []);
        $history[] = ['at' => now()->toIso8601String(), 'version' => $this->version(), 'rules' => $this->rules()];

        Setting::write('safety.rules', $newRules, 'safety');
        Setting::write('safety.rules_history', array_slice($history, -20), 'safety');

        AuditLog::record('safety.rules.updated', $admin, null, ['meta' => ['version' => $newRules['version']]]);
        $this->rules = null;

        return $newRules;
    }
}
