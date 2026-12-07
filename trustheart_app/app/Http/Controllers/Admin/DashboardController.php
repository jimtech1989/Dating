<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Boost;
use App\Models\Conversation;
use App\Models\GiftSend;
use App\Models\Like;
use App\Models\LoginHistory;
use App\Models\Message;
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
        $days = (int) min(365, max(1, $request->integer('days', 30)));
        $since = now()->subDays($days);
        $today = now()->startOfDay();

        $revenue = Transaction::query()
            ->where('status', \App\Enums\TransactionStatus::Completed)
            ->where('created_at', '>=', $since)
            ->sum('canonical_amount_kes');

        $revenueToday = Transaction::query()
            ->where('status', \App\Enums\TransactionStatus::Completed)
            ->where('created_at', '>=', $today)
            ->sum('canonical_amount_kes');

        $signups = User::query()->where('created_at', '>=', $since)->count();
        $signupsToday = User::query()->where('created_at', '>=', $today)->count();

        $verifications = Verification::query()
            ->where('created_at', '>=', $since)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        // 14-day series for the dashboard sparklines (missing days filled with 0).
        $signupsSeries = $this->dailySeries(
            User::query()->where('created_at', '>=', now()->subDays(13))->toBase(),
            'created_at'
        );
        $revenueSeries = $this->dailySeries(
            Transaction::query()
                ->where('status', \App\Enums\TransactionStatus::Completed)
                ->where('created_at', '>=', now()->subDays(13))
                ->toBase(),
            'created_at'
        );

        return view('admin.dashboard', [
            'revenue' => $revenue,
            'revenueToday' => $revenueToday,
            'signups' => $signups,
            'signupsToday' => $signupsToday,
            'verifications' => $verifications,
            'openReports' => Report::query()->where('status', \App\Enums\ReportStatus::Open)->count(),
            'fraudBlocks' => User::query()->where('is_banned', true)->where('banned_at', '>=', $since)->count(),
            'pendingReviews' => Verification::query()->where('status', \App\Enums\VerificationStatus::InReview)->count(),
            'totalUsers' => User::query()->count(),
            'activeToday' => LoginHistory::query()->where('created_at', '>=', $today)->distinct()->count('user_id'),
            'messagesToday' => Message::query()->where('created_at', '>=', $today)->count(),
            'conversations' => Conversation::query()->count(),
            'likes' => Like::query()->where('created_at', '>=', $since)->count(),
            'giftsSent' => GiftSend::query()->where('created_at', '>=', $since)->count(),
            'boosts' => Boost::query()->where('created_at', '>=', $since)->count(),
            'purchases' => Purchase::query()->where('created_at', '>=', $since)->count(),
            'recentUsers' => User::query()->latest()->limit(8)->get(['id', 'name', 'email', 'created_at', 'is_banned']),
            'recentPayments' => Transaction::query()->latest()->limit(8)->get(['id', 'user_id', 'canonical_amount_kes', 'status', 'created_at']),
            'signupsSeries' => $signupsSeries,
            'revenueSeries' => $revenueSeries,
            'days' => $days,
        ]);
    }

    /** Count rows per calendar day over the last 14 days, zero-filled. */
    private function dailySeries(\Illuminate\Database\Query\Builder $query, string $column): array
    {
        $rows = (clone $query)
            ->selectRaw("DATE({$column}) as d, COUNT(*) as c")
            ->groupByRaw("DATE({$column})")
            ->orderByRaw("DATE({$column})")
            ->pluck('c', 'd');

        $series = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i)->format('Y-m-d');
            $series[$day] = (int) ($rows[$day] ?? 0);
        }

        return $series;
    }
}
