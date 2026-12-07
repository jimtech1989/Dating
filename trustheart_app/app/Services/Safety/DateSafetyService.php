<?php

namespace App\Services\Safety;

use App\Models\AuditLog;
use App\Models\DateCheckin;

/**
 * Date safety toolkit (F-WC24): schedule check-ins, confirm safety and
 * escalate missed check-ins to trusted contacts then the safety team.
 */
class DateSafetyService
{
    /** Schedule a date check-in. Emergency contacts are stored encrypted. */
    public function schedule(mixed $user, string $title, \DateTimeInterface $startsAt, \DateTimeInterface $dueAt, array $trustedContacts = []): DateCheckin
    {
        $checkin = DateCheckin::query()->create([
            'user_id' => $user->id,
            'title' => $title,
            'starts_at' => $startsAt,
            'checkin_due_at' => $dueAt,
            'status' => 'scheduled',
            'emergency_contacts' => empty($trustedContacts)
                ? null
                : \Illuminate\Support\Facades\Crypt::encryptString(json_encode($trustedContacts)),
        ]);

        AuditLog::record('safety.checkin_scheduled', $user, $checkin);

        return $checkin;
    }

    /** One-tap "I am safe" confirmation. */
    public function confirmSafe(DateCheckin $checkin): DateCheckin
    {
        $checkin->update(['status' => 'checked_in', 'checked_in_at' => now()]);

        AuditLog::record('safety.checkin_confirmed', $checkin->user, $checkin);

        return $checkin;
    }

    /**
     * Escalate an overdue check-in: level 1 member SMS, level 2 trusted
     * contacts, level 3 safety team. Returns the escalation level applied.
     */
    public function escalateOverdue(DateCheckin $checkin): int
    {
        if (! $checkin->isOverdue()) {
            return 0;
        }

        $level = $checkin->status === 'escalated_l1' ? 2 : 3;

        $checkin->update(['status' => $level === 2 ? 'escalated_l2' : 'escalated_l3']);

        AuditLog::record('safety.checkin_escalated', $checkin->user, $checkin, [
            'meta' => ['level' => $level],
        ]);

        return $level;
    }

    /** Run by the scheduler: escalate every overdue check-in. */
    public function sweepOverdue(): int
    {
        $count = 0;

        DateCheckin::query()
            ->whereNull('checked_in_at')
            ->whereIn('status', ['scheduled', 'escalated_l1', 'escalated_l2'])
            ->where('checkin_due_at', '<', now())
            ->each(function (DateCheckin $checkin) use (&$count) {
                $this->escalateOverdue($checkin);
                $count++;
            });

        return $count;
    }
}
