<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\Fraud\FraudScorer;
use Illuminate\Http\Request;

class FraudConsoleController extends Controller
{
    public function index(Request $request, FraudScorer $scorer)
    {
        $users = User::query()
            ->orderByDesc('fraud_score')
            ->when($request->filled('level'), function ($q) use ($request) {
                match ($request->input('level')) {
                    'high' => $q->where('fraud_score', '>=', 70),
                    'medium' => $q->whereBetween('fraud_score', [40, 69]),
                    default => $q->where('fraud_score', '<', 40),
                };
            })
            ->paginate(25);

        return view('admin.fraud', ['users' => $users]);
    }

    public function shadowBan(Request $request, User $user, FraudScorer $scorer)
    {
        $user->update(['shadow_banned_at' => now()]);

        AuditLog::record('admin.fraud.shadow_ban', $request->user(), $user);

        return back()->with('status', 'User shadow-banned (their profile is hidden from others but they can still log in).');
    }
}
