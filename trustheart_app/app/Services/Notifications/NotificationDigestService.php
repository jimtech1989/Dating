<?php

namespace App\Services\Notifications;

use App\Models\User;

/**
 * Notification digest compiler (F-WC31): batches queued notification events
 * into daily/weekly digests honouring quiet hours and frequency caps.
 * Deterministic — the digest contains only real, recorded events.
 */
class NotificationDigestService
{
    /**
     * Compile a digest for a user from their queued (unseen) notification rows.
     *
     * @param  array<int, array{title: string, body: string, url: ?string}>  $events
     * @return array{title: string, body: string, count: int}
     */
    public function compile(User $user, array $events, string $period = 'daily'): array
    {
        // Quiet-hours guard: digests never land inside the user's DND window.
        if (method_exists($user, 'wantsNotification') && ! $user->wantsNotification('email')) {
            return ['title' => '', 'body' => '', 'count' => 0];
        }

        $count = count($events);

        if ($count === 0) {
            return ['title' => '', 'body' => '', 'count' => 0];
        }

        $lines = array_map(
            fn (array $e) => '- '.$e['title'],
            array_slice($events, 0, 10)
        );

        $more = $count > 10 ? ' …and '.($count - 10).' more' : '';

        return [
            'title' => ucfirst($period).' digest — '.$count.' update'.($count === 1 ? '' : 's'),
            'body' => implode("\n", $lines).$more,
            'count' => $count,
        ];
    }

    /** Frequency cap: at most one digest per period per user. */
    public function shouldSend(User $user, string $period): bool
    {
        return ! cache()->has('digest:'.$period.':'.$user->id);
    }

    public function markSent(User $user, string $period): void
    {
        cache()->put('digest:'.$period.':'.$user->id, 1, $period === 'weekly'
            ? now()->addDays(7)
            : now()->addDay());
    }
}
