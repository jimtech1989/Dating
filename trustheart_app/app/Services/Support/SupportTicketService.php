<?php

namespace App\Services\Support;

use App\Models\AuditLog;
use App\Models\SupportMessage;
use App\Models\SupportTicket;

/**
 * Support desk (F-WC27): ticket intake, staff replies with SLA timers and
 * thread history. Deterministic — no AI in the resolution path.
 */
class SupportTicketService
{
    public function open(mixed $user, string $subject, string $category, string $body, string $priority = 'normal'): SupportTicket
    {
        $ticket = SupportTicket::query()->create([
            'user_id' => $user?->id,
            'subject' => $subject,
            'category' => $category,
            'priority' => $priority,
            'status' => 'open',
        ]);

        SupportMessage::query()->create([
            'support_ticket_id' => $ticket->id,
            'author_id' => $user?->id,
            'from_staff' => false,
            'body' => $body,
        ]);

        AuditLog::record('support.ticket_opened', $user, $ticket);

        return $ticket;
    }

    public function reply(SupportTicket $ticket, mixed $author, string $body, bool $fromStaff): SupportMessage
    {
        $message = SupportMessage::query()->create([
            'support_ticket_id' => $ticket->id,
            'author_id' => $author?->id,
            'from_staff' => $fromStaff,
            'body' => $body,
        ]);

        // SLA timer: first staff response.
        if ($fromStaff && $ticket->first_response_at === null) {
            $ticket->update(['first_response_at' => now(), 'status' => 'in_progress']);
        }

        return $message;
    }

    public function resolve(SupportTicket $ticket, string $summary): void
    {
        $ticket->update(['status' => 'resolved', 'resolved_at' => now()]);

        $this->reply($ticket, null, $summary, true);

        AuditLog::record('support.ticket_resolved', null, $ticket);
    }

    /** Tickets breaching first-response SLA (4h L1 / 24h L2). */
    public function breachingSla(): \Illuminate\Database\Eloquent\Collection
    {
        return SupportTicket::query()
            ->whereNull('first_response_at')
            ->whereNull('resolved_at')
            ->where('created_at', '<', now()->subHours(4))
            ->orderBy('created_at')
            ->get();
    }
}
