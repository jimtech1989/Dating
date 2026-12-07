<?php

namespace App\Services\Chat;

use App\Models\Message;
use Illuminate\Support\Str;

/**
 * Deterministic chat spam heuristics (F-CHAT2-011) — link velocity,
 * copy-paste bursts and message velocity. No AI involvement.
 */
class SpamHeuristics
{
    /**
     * @return array{spammy: bool, reasons: list<string>}
     */
    public function analyse(int $senderId, string $body, ?int $conversationId = null): array
    {
        $reasons = [];

        // Link velocity: > 3 links inside 60 seconds.
        $recent = Message::query()
            ->where('sender_id', $senderId)
            ->where('created_at', '>=', now()->subMinute())
            ->get('body');

        $linkCount = 0;
        $bodies = [];
        foreach ($recent as $message) {
            $linkCount += preg_match_all('/https?:\/\/|www\./i', (string) $message->body, $m);
            $bodies[] = trim((string) $message->body);
        }

        if ($linkCount > 3) {
            $reasons[] = 'link_velocity';
        }

        // Copy-paste burst: same body sent 3+ times in a minute.
        $counts = array_count_values($bodies);
        if (max($counts ?: [0]) >= 3 && trim($body) !== '') {
            $reasons[] = 'copy_paste_burst';
        }

        // Message velocity: > 20 messages in a minute.
        if ($recent->count() > 20) {
            $reasons[] = 'message_velocity';
        }

        return ['spammy' => $reasons !== [], 'reasons' => $reasons];
    }
}
