<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Report;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $days = $request->integer('days', 30);
        $since = now()->subDays($days);

        $revenue = Transaction::query()
            ->where('status', \App\Enums\TransactionStatus::Completed)
            ->where('created_at', '>=', $since)
            ->sum('canonical_amount_kes');

        $signups = User::query()->where('created_at', '>=', $since)->count();

        $verifications = Verification::query()
            ->where('created_at', '>=', $since)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'revenue' => $revenue,
            'signups' => $signups,
            'verifications' => $verifications,
            'openReports' => Report::query()->where('status', \App\Enums\ReportStatus::Open)->count(),
            'fraudBlocks' => User::query()->where('is_banned', true)->where('banned_at', '>=', $since)->count(),
            'pendingReviews' => Verification::query()->where('status', \App\Enums\VerificationStatus::InReview)->count(),
            'totalUsers' => User::query()->count(),
            'days' => $days,
        ]);
    }
}
