<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\Orientation;
use App\Enums\VerificationStatus;
use App\Enums\VerificationType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'phone_verified_at',
        'email_verified_at',
        'gender',
        'gender_custom',
        'pronouns',
        'orientation',
        'dob',
        'country',
        'city',
        'latitude',
        'longitude',
        'timezone',
        'locale',
        'currency',
        'referral_code',
        'referred_by',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'last_seen_at',
        'is_banned',
        'banned_at',
        'ban_reason',
        'shadow_banned_at',
        'fraud_score',
        'onboarding_step',
        'failed_login_count',
        'locked_until',
        'password_changed_at',
        'onboarding_completed_at',
        'preferences',
        'new_email',
        'new_phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'banned_at' => 'datetime',
            'shadow_banned_at' => 'datetime',
            'locked_until' => 'datetime',
            'password_changed_at' => 'datetime',
            'onboarding_completed_at' => 'datetime',
            'dob' => 'date',
            'is_banned' => 'boolean',
            'gender' => Gender::class,
            'orientation' => Orientation::class,
            'fraud_score' => 'float',
            'password' => 'hashed',
            'preferences' => 'array',
        ];
    }

    // ------------------------------------------------------------------
    // Relations
    // ------------------------------------------------------------------

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('position');
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(Verification::class);
    }

    public function verificationAttempts(): HasMany
    {
        return $this->hasMany(VerificationAttempt::class);
    }

    public function loginHistory(): HasMany
    {
        return $this->hasMany(LoginHistory::class);
    }

    public function trustedDevices(): HasMany
    {
        return $this->hasMany(TrustedDevice::class);
    }

    public function passwordHistory(): HasMany
    {
        return $this->hasMany(PasswordHistory::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class, 'blocker_id');
    }

    public function blockedBy(): HasMany
    {
        return $this->hasMany(Block::class, 'blocked_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function creditLedger(): HasMany
    {
        return $this->hasMany(CreditLedger::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, 'liker_id');
    }

    public function likedBy(): HasMany
    {
        return $this->hasMany(Like::class, 'liked_id');
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class)
            ->withPivot('last_read_at', 'is_muted', 'is_pinned', 'is_archived')
            ->withTimestamps();
    }

    public function verificationsApproved(): HasMany
    {
        return $this->verifications()->where('status', VerificationStatus::Approved);
    }

    public function consents(): HasMany
    {
        return $this->hasMany(Consent::class);
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    public function age(): ?int
    {
        return $this->dob?->age;
    }

    public function isAdult(): bool
    {
        return $this->age() !== null && $this->age() >= config('trustheart.safety.min_age');
    }

    public function hasVerified(VerificationType $type): bool
    {
        return $this->verificationsApproved()
            ->where('type', $type)
            ->exists();
    }

    public function isFaceVerified(): bool
    {
        return $this->hasVerified(VerificationType::Face);
    }

    public function verificationBadgeCount(): int
    {
        return $this->verificationsApproved()->count();
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->gt(now()->subMinutes(2));
    }

    public function isShadowBanned(): bool
    {
        return $this->shadow_banned_at !== null;
    }

    public function creditBalance(): int
    {
        return (int) $this->creditLedger()->sum('delta');
    }

    public function dailyMessagesUsed(): int
    {
        return (int) Message::where('sender_id', $this->id)
            ->where('created_at', '>=', now()->startOfDay())
            ->count();
    }

    public function dailyMessageQuota(): int
    {
        $base = config('trustheart.chat.free_daily_messages');
        $bonus = $this->isFaceVerified()
            ? config('trustheart.chat.verified_bonus_daily_messages')
            : 0;

        return $base + $bonus;
    }

    /** F-AUTH2-043 — per-channel notification preference (default true). */
    public function wantsNotification(string $channel): bool
    {
        return (bool) data_get($this->preferences, "notifications.{$channel}", true);
    }
}
