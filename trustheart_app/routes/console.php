<?php

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('trustheart:expire-passes', function () {
    Subscription::query()
        ->where('status', 'active')
        ->whereNotNull('ends_at')
        ->where('ends_at', '<=', now())
        ->update(['status' => 'expired']);

    $this->info('Expired passes updated.');
})->purpose('Expire finished chat passes and subscriptions');

Artisan::command('trustheart:reverify-due', function () {
    $months = (int) config('trustheart.verification.reverify_every_months', 12);

    User::query()
        ->whereHas('verifications', function ($q) use ($months) {
            $q->where('type', 'face')
                ->where('status', 'approved')
                ->where('expires_at', '<=', now()->addDays(7));
        })
        ->each(function (User $user) use ($months) {
            $user->notify(new \App\Notifications\ReverificationRequired());
        });

    $this->info('Re-verification reminders sent.');
})->purpose('Notify members whose face verification is expiring');

// cPanel cron: * * * * * php /home/USER/trustheart_app/artisan schedule:run >> /dev/null 2>&1
Schedule::command('trustheart:expire-passes')->dailyAt('01:00');
Schedule::command('trustheart:reverify-due')->dailyAt('06:00');
Schedule::command('queue:restart')->hourly();
Schedule::command('model:prune')->dailyAt('02:00');
