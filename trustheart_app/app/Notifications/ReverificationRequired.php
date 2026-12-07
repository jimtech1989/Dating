<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReverificationRequired extends Notification
{
    use Queueable;

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Keep your LoveConnect verified badge ✓')
            ->line('Your live face verification is due for renewal soon.')
            ->line('Re-verify in under a minute to keep your verified badge and trust score.')
            ->action('Re-verify now', route('verification.show'))
            ->line('Every profile with a ✓ has passed live face motion verification — no static selfies accepted.');
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return ['type' => 'reverification', 'url' => route('verification.show')];
    }
}
