<?php

namespace App\Services\Auth;

use App\Models\PasswordHistory;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Password history — blocks reuse of the last N passwords (F-AUTH2-012).
 * Pure bcrypt comparison; no AI involvement.
 */
class PasswordHistoryService
{
    public const KEEP = 5;

    public function isReused(User $user, string $plainPassword): bool
    {
        // Current password first.
        if (Hash::check($plainPassword, $user->password)) {
            return true;
        }

        return PasswordHistory::query()
            ->where('user_id', $user->id)
            ->latest()
            ->limit(self::KEEP)
            ->get()
            ->contains(fn (PasswordHistory $entry) => Hash::check($plainPassword, $entry->password_hash));
    }

    public function record(User $user, string $plainPassword): void
    {
        PasswordHistory::query()->create([
            'user_id' => $user->id,
            'password_hash' => Hash::make($plainPassword),
        ]);

        // Keep the table trimmed to the policy window.
        PasswordHistory::query()
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->offset(self::KEEP)
            ->limit(1000)
            ->delete();

        $user->forceFill(['password_changed_at' => now()])->save();
    }
}
