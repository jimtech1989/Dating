<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Like;
use App\Models\User;
use App\Services\Chat\ChatService;
use Illuminate\Http\Request;

class DiscoveryController extends Controller
{
    /** Swipe / grid / list discovery with advanced filters. */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = User::query()
            ->where('id', '!=', $user->id)
            ->where('is_banned', false)
            ->whereNull('deleted_at')
            ->whereDoesntHave('blockedBy', fn ($q) => $q->where('blocker_id', $user->id))
            ->whereDoesntHave('blocks', fn ($q) => $q->where('blocked_id', $user->id))
            ->whereHas('photos')
            ->whereHas('profile', fn ($q) => $q->where('visibility', '!=', 'hidden'));

        // Orientation-aware discovery.
        if ($user->orientation?->value === 'straight') {
            $query->where('gender', $user->gender === \App\Enums\Gender::Man ? \App\Enums\Gender::Woman->value : \App\Enums\Gender::Man->value);
        }

        // Filters.
        if ($request->filled('age_min')) {
            $query->where('dob', '<=', now()->subYears((int) $request->input('age_min'))->endOfYear());
        }
        if ($request->filled('age_max')) {
            $query->where('dob', '>=', now()->subYears((int) $request->input('age_max'))->startOfYear());
        }
        if ($request->filled('country')) {
            $query->where('country', $request->input('country'));
        }
        if ($request->boolean('verified_only')) {
            $query->whereHas('verifications', fn ($q) => $q->where('type', 'face')->where('status', 'approved'));
        }
        if ($request->boolean('online_now')) {
            $query->where('last_seen_at', '>=', now()->subMinutes(5));
        }
        if ($request->filled('intent')) {
            $query->whereHas('profile', fn ($q) => $q->where('intent', $request->input('intent')));
        }

        $members = $query->with(['photos', 'profile', 'verifications'])
            ->inRandomOrder()
            ->paginate($request->integer('per_page', 24))
            ->withQueryString();

        return view('discovery.index', [
            'members' => $members,
            'mode' => $request->input('mode', 'grid'),
        ]);
    }

    public function quickSearch(Request $request)
    {
        $request->validate([
            'gender' => 'required|string',
            'looking_for' => 'required|string',
            'location' => 'nullable|string',
        ]);

        return redirect()->route('discover', [
            'gender' => $request->input('gender'),
            'country' => $request->input('location'),
        ]);
    }

    public function like(Request $request, User $user, ChatService $chat)
    {
        return $this->recordLike($request, $user, false, $chat);
    }

    public function superLike(Request $request, User $user, ChatService $chat)
    {
        return $this->recordLike($request, $user, true, $chat);
    }

    protected function recordLike(Request $request, User $target, bool $super, ChatService $chat)
    {
        $user = $request->user();

        $like = Like::query()->updateOrCreate(
            ['liker_id' => $user->id, 'liked_id' => $target->id],
            ['is_super' => $super]
        );

        $isMatch = Like::query()
            ->where('liker_id', $target->id)
            ->where('liked_id', $user->id)
            ->exists();

        if ($isMatch) {
            $like->update(['matched_at' => now()]);

            Like::query()
                ->where('liker_id', $target->id)
                ->where('liked_id', $user->id)
                ->update(['matched_at' => now()]);

            $chat->startConversation($user, $target);

            return response()->json(['matched' => true, 'message' => "It's a match! 🎉"]);
        }

        return response()->json(['matched' => false, 'message' => $super ? 'Super Like sent!' : 'Like sent.']);
    }

    public function pass(Request $request, User $user)
    {
        return response()->json(['ok' => true]);
    }

    public function matches(Request $request)
    {
        $matches = $request->user()->likes()
            ->whereNotNull('matched_at')
            ->with('liked.photos')
            ->latest('matched_at')
            ->get();

        return view('discovery.matches', ['matches' => $matches]);
    }

    public function unmatch(Request $request, User $user)
    {
        Like::query()
            ->where(function ($q) use ($request, $user) {
                $q->where(function ($inner) use ($request, $user) {
                    $inner->where('liker_id', $request->user()->id)->where('liked_id', $user->id);
                })->orWhere(function ($inner) use ($request, $user) {
                    $inner->where('liker_id', $user->id)->where('liked_id', $request->user()->id);
                });
            })
            ->update(['matched_at' => null]);

        return back()->with('status', 'Unmatched.');
    }

    /** Premium: see who liked you. */
    public function likesYou(Request $request)
    {
        $user = $request->user();

        $hasPremium = $user->subscriptions()->where('status', 'active')->exists();
        abort_unless($hasPremium, 402, 'Upgrade to see who likes you.');

        $likes = $user->likedBy()->with('liker.photos')->latest()->get();

        return view('discovery.likes-you', ['likes' => $likes]);
    }
}
