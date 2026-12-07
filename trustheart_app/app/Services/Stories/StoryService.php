<?php

namespace App\Services\Stories;

use App\Models\Story;
use App\Models\StoryView;

/**
 * Stories service (F-WC5): publish with audience scoping, 24h expiry,
 * honest view counts and author-only analytics.
 */
class StoryService
{
    /** Publish a story; expires in 24h (F-WC5-018). */
    public function publish(mixed $user, string $type, ?int $mediaId, ?string $body, string $audience = 'matches'): Story
    {
        return Story::query()->create([
            'user_id' => $user->id,
            'type' => $type,
            'media_id' => $mediaId,
            'body' => $body,
            'audience' => $audience,
            'expires_at' => now()->addDay(),
            'published_at' => now(),
        ]);
    }

    /** Record a view (unique per user — F-WC5-021). */
    public function markViewed(Story $story, mixed $user): void
    {
        if ($story->user_id === $user->id) {
            return; // authors don't inflate their own counts
        }

        StoryView::query()->firstOrCreate([
            'story_id' => $story->id,
            'user_id' => $user->id,
        ]);
    }

    /** Author-only view list (F-WC5-020). */
    public function viewers(Story $story): \Illuminate\Database\Eloquent\Collection
    {
        return $story->views()->with('user')->get();
    }

    /** Scheduler: soft-delete expired stories (retention: 30d archive via soft deletes). */
    public function expireDue(): int
    {
        return Story::query()
            ->whereNull('deleted_at')
            ->where('expires_at', '<', now())
            ->delete(); // soft delete
    }
}
