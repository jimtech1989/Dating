<?php

namespace App\Services\Insights;

use App\Models\Message;
use App\Models\Profile;

/**
 * Member insights (F-WC35): honest, self-scoped statistics and
 * profile-strength scoring with transparent factors. No fabricated numbers.
 */
class MemberInsightsService
{
    /** Profile strength 0–100 from transparent, checkable factors (F-WC35-001). */
    public function profileStrength(mixed $user): array
    {
        $profile = Profile::query()->where('user_id', $user->id)->first();

        $factors = [
            'has_photo' => $profile?->photo_path ? 15 : 0,
            'has_bio' => filled($profile?->bio) ? 15 : 0,
            'has_headline' => filled($profile?->headline) ? 10 : 0,
            'interests' => min(15, 3 * count((array) ($profile->interests ?? []))),
            'verified' => $user->verified_at ? 20 : 0,
            'questionnaire' => min(15, \App\Models\CompatibilityAnswer::query()->where('user_id', $user->id)->count()),
            'intent_set' => filled($profile?->intent) ? 10 : 0,
        ];

        return [
            'score' => min(100, array_sum($factors)),
            'factors' => $factors,
        ];
    }

    /** Own activity stats — real counts only, honest denominators (F-WC35-010). */
    public function activityStats(mixed $user, int $days = 30): array
    {
        $since = now()->subDays($days);

        return [
            'messages_sent' => Message::query()->where('sender_id', $user->id)->where('created_at', '>=', $since)->count(),
            'period_days' => $days,
            'note' => 'Counts reflect recorded activity only.',
        ];
    }

    /** Weekly digest content (deterministic tips keyed to weaknesses). */
    public function tips(mixed $user): array
    {
        $strength = $this->profileStrength($user);
        $tips = [];

        foreach ($strength['factors'] as $factor => $points) {
            if ($points === 0 && $factor !== 'questionnaire') {
                $tips[] = 'Add a '.$factor.' to strengthen your profile.';
            }
        }

        return $tips;
    }
}
