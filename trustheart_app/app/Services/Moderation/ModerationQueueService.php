<?php

namespace App\Services\Moderation;

use App\Models\AuditLog;
use App\Models\ModerationCase;

/**
 * Moderation operations (F-WC25): queue triage with claim-locking, SLA
 * timers, action taxonomy and full audit on every decision.
 */
class ModerationQueueService
{
    /** Open a case from a report or auto-flag (F-WC25-001). */
    public function open(mixed $subject, string $category, ?mixed $reporter = null, string $severity = 'normal'): ModerationCase
    {
        return ModerationCase::query()->create([
            'subject_type' => $subject::class,
            'subject_id' => $subject->id,
            'reporter_id' => $reporter?->id,
            'category' => $category,
            'severity' => $severity,
            'status' => 'open',
        ]);
    }

    /** Claim a case (prevents double review — F-WC25-004). */
    public function claim(ModerationCase $case, mixed $moderator): ModerationCase
    {
        abort_if($case->assignee_id !== null && $case->assignee_id !== $moderator->id, 409, 'Case already claimed.');

        $case->update(['assignee_id' => $moderator->id, 'status' => 'in_review', 'first_action_at' => $case->first_action_at ?? now()]);

        return $case;
    }

    /**
     * Apply a moderation action (F-WC25-010…014) with audit.
     * Actions: dismiss | warn | remove_content | shadow_ban | temp_ban | perm_ban | escalate.
     */
    public function act(ModerationCase $case, mixed $moderator, string $action, string $notes = ''): ModerationCase
    {
        abort_unless(in_array($action, [
            'dismiss', 'warn', 'remove_content', 'shadow_ban', 'temp_ban', 'perm_ban', 'escalate',
        ], true), 422, 'Unknown moderation action.');

        $case->resolve($action, $notes);

        AuditLog::record('moderation.action', $moderator, $case, [
            'meta' => ['action' => $action, 'severity' => $case->severity],
        ]);

        return $case;
    }

    /** Cases breaching the 24h first-action SLA (F-WC25-002). */
    public function breachingSla(): \Illuminate\Database\Eloquent\Collection
    {
        return ModerationCase::query()
            ->whereNull('first_action_at')
            ->where('status', 'open')
            ->where('created_at', '<', now()->subDay())
            ->orderBy('created_at')
            ->get();
    }
}
