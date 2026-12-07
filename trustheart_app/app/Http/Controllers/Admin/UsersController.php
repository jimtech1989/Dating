<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->with('roles');

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(fn ($s) => $s->where('name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%"));
        }

        if ($request->filled('status')) {
            match ($request->input('status')) {
                'banned' => $query->where('is_banned', true),
                'unverified' => $query->whereNull('email_verified_at'),
                default => null,
            };
        }

        return view('admin.users', [
            'users' => $query->latest()->paginate(25)->withQueryString(),
        ]);
    }

    public function show(User $user)
    {
        return view('admin.user-show', [
            'member' => $user->load(['profile', 'photos', 'verifications', 'purchases', 'loginHistory', 'reports']),
        ]);
    }

    public function ban(Request $request, User $user)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        $user->update([
            'is_banned' => true,
            'banned_at' => now(),
            'ban_reason' => $request->input('reason'),
        ]);

        AuditLog::record('admin.user.banned', $request->user(), $user, ['meta' => ['reason' => $request->input('reason')]]);

        return back()->with('status', 'User banned.');
    }

    public function unban(Request $request, User $user)
    {
        $user->update(['is_banned' => false, 'banned_at' => null, 'ban_reason' => null]);

        AuditLog::record('admin.user.unbanned', $request->user(), $user);

        return back()->with('status', 'User unbanned.');
    }
}
