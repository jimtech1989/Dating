<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load(['profile', 'photos']);

        return view('profile.edit', ['user' => $user, 'profile' => $user->profile]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'headline' => 'nullable|string|max:160',
            'bio' => 'nullable|string|max:2000',
            'height_cm' => 'nullable|integer|between:120,230',
            'education' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:100',
            'smoking' => 'nullable|string|max:32',
            'drinking' => 'nullable|string|max:32',
            'children' => 'nullable|string|max:32',
            'pets' => 'nullable|string|max:32',
            'occupation' => 'nullable|string|max:100',
            'industry' => 'nullable|string|max:100',
            'intent' => 'nullable|string|max:32',
            'looking_for' => 'nullable|array',
            'languages' => 'nullable|array',
            'interests' => 'nullable|array|max:20',
            'city' => 'nullable|string|max:100',
            'visibility' => 'required|in:public,verified_only,hidden',
            'incognito' => 'boolean',
            'hide_from_search' => 'boolean',
            'verified_only_inbox' => 'boolean',
        ]);

        $user->update($data);
        $user->profile->update($data);
        $user->profile->recomputeCompleteness();

        \App\Models\AuditLog::record('profile.updated', $user, $user->profile, [
            'meta' => ['fields' => array_keys($data)],
        ]);

        return back()->with('status', 'Profile updated.');
    }

    public function show(User $user)
    {
        abort_if($user->is_banned || $user->trashed(), 404);

        return view('profile.show', [
            'member' => $user->load(['photos', 'profile', 'verifications']),
        ]);
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $user = $request->user();

        abort_if($user->photos()->count() >= 9, 422, 'Maximum 9 photos.');

        $path = $request->file('photo')->store("members/{$user->id}", 'private');

        Photo::query()->create([
            'user_id' => $user->id,
            'path' => $path,
            'position' => $user->photos()->count(),
            'is_primary' => $user->photos()->count() === 0,
            'phash' => sha1((string) file_get_contents($request->file('photo')->getRealPath())),
            'width' => $request->file('photo')->getWidth(),
            'height' => $request->file('photo')->getHeight(),
        ]);

        return back()->with('status', 'Photo uploaded — pending moderation.');
    }

    public function deletePhoto(Request $request, Photo $photo)
    {
        abort_unless($photo->user_id === $request->user()->id, 403);

        Storage::disk('private')->delete($photo->path);
        $photo->delete();

        return back()->with('status', 'Photo removed.');
    }

    public function reorderPhotos(Request $request)
    {
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);

        foreach ((array) $request->input('order') as $index => $photoId) {
            Photo::query()
                ->where('user_id', $request->user()->id)
                ->where('id', $photoId)
                ->update(['position' => $index]);
        }

        return back()->with('status', 'Photos reordered.');
    }
}
