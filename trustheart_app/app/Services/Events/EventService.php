<?php

namespace App\Services\Events;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\EventRsvp;

/**
 * Events & meetups service (F-WC3): publish → RSVP → waitlist → check-in,
 * with capacity enforcement and audited organiser actions.
 */
class EventService
{
    public function publish(Event $event): Event
    {
        abort_if($event->status !== 'draft', 422, 'Only draft events can be published.');
        $event->update(['status' => 'published']);

        AuditLog::record('event.published', $event->host, $event);

        return $event;
    }

    /** RSVP with capacity + waitlist enforcement (F-WC3-009/010). */
    public function rsvp(Event $event, mixed $user, string $status = 'going'): EventRsvp
    {
        $finalStatus = $status;

        if ($status === 'going' && ! $event->hasCapacity()) {
            $finalStatus = 'waitlist';
        }

        return EventRsvp::query()->updateOrCreate(
            ['event_id' => $event->id, 'user_id' => $user->id],
            ['status' => $finalStatus]
        );
    }

    /** Host QR/manual check-in (F-WC3-011). */
    public function checkIn(Event $event, mixed $user): EventRsvp
    {
        $rsvp = EventRsvp::query()
            ->where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $rsvp->update(['status' => 'checked_in', 'checked_in_at' => now()]);

        AuditLog::record('event.checked_in', $event->host, $rsvp);

        return $rsvp;
    }

    /** Cancel and promote the first waitlisted member (F-WC3-018). */
    public function cancelRsvp(Event $event, mixed $user): void
    {
        EventRsvp::query()
            ->where('event_id', $event->id)
            ->where('user_id', $user->id)
            ->update(['status' => 'cancelled']);

        $next = EventRsvp::query()
            ->where('event_id', $event->id)
            ->where('status', 'waitlist')
            ->orderBy('created_at')
            ->first();

        $next?->update(['status' => 'going']);
    }
}
