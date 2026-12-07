<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referral;

/**
 * Referral programme console (F-WC11): codes, attribution and rewards.
 */
class ReferralAdminController extends Controller
{
    public function index()
    {
        return view('admin.referrals.index', [
            'referrals' => Referral::query()->with(['referrer', 'referred'])->orderByDesc('created_at')->paginate(30),
            'stats' => [
                'issued' => Referral::query()->where('status', 'issued')->count(),
                'joined' => Referral::query()->where('status', 'joined')->count(),
                'rewarded' => Referral::query()->where('status', 'rewarded')->count(),
                'credits' => (int) Referral::query()->sum('reward_credits'),
            ],
        ]);
    }
}
