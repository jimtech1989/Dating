<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Block;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(Request $request)
    {
        return view('settings.edit', ['user' => $request->user()->load('profile')]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'locale' => 'required|in:en,sw',
            'currency' => 'required|string|size:3',
            'timezone' => 'required|string|max:64',
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'quiet_from' => 'nullable|date_format:H:i',
            'quiet_to' => 'nullable|date_format:H:i',
        ]);

        $request->user()->update($request->only(['locale', 'currency', 'timezone']));

        return back()->with('status', 'Settings saved.');
    }

    public function block(Request $request, User $user)
    {
        Block::query()->updateOrCreate([
            'blocker_id' => $request->user()->id,
            'blocked_id' => $user->id,
        ]);

        AuditLog::record('user.blocked', $request->user(), $user);

        return back()->with('status', 'Member blocked.');
    }

    public function report(Request $request, User $user)
    {
        $request->validate([
            'category' => 'required|string',
            'description' => 'nullable|string|max:2000',
        ]);

        Report::query()->create([
            'reporter_id' => $request->user()->id,
            'reported_id' => $user->id,
            'category' => $request->input('category'),
            'description' => $request->input('description'),
            'sla_due_at' => now()->addHours(48),
            'source' => 'profile',
        ]);

        return back()->with('status', 'Report submitted. Our Trust & Safety team will review it.');
    }

    /** GDPR / Kenya DPA 2019 data export. */
    public function export(Request $request)
    {
        $user = $request->user()->load(['profile', 'photos', 'verifications', 'purchases', 'messages']);

        $export = [
            'account' => $user->only(['id', 'name', 'email', 'phone', 'country', 'city', 'created_at']),
            'profile' => $user->profile,
            'photos' => $user->photos->map->only(['id', 'path', 'created_at']),
            'verifications' => $user->verifications->map->only(['type', 'status', 'created_at']),
            'purchases' => $user->purchases,
            'consents' => $user->consents,
        ];

        AuditLog::record('data.export', $user, $user);

        return response()->json($export)
            ->header('Content-Disposition', 'attachment; filename="loveconnect-data-export.json"');
    }

    /** Soft-delete with 30-day grace period, then hard delete. */
    public function destroy(Request $request)
    {
        $request->validate(['confirm' => 'required|in:DELETE']);

        $user = $request->user();

        AuditLog::record('account.deleted', $user, $user);
        $user->delete(); // soft delete (grace period per retention policy)

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Your account has been scheduled for deletion.');
    }

    public function notifications(Request $request)
    {
        $notifications = $request->user()->notifications()->latest()->paginate(30);

        return view('settings.notifications', ['notifications' => $notifications]);
    }
}
