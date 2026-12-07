<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyLedger;
use App\Services\Loyalty\LoyaltyService;

/**
 * Loyalty console (F-WC12): points ledger and tier distribution.
 */
class LoyaltyAdminController extends Controller
{
    public function __construct(private LoyaltyService $loyalty)
    {
    }

    public function index()
    {
        $tiers = [];
        foreach (array_keys(LoyaltyService::TIERS) as $tier) {
            $tiers[$tier] = 0;
        }

        return view('admin.loyalty.index', [
            'ledger' => LoyaltyLedger::query()->with('user')->orderByDesc('created_at')->paginate(30),
            'tiers' => $tiers,
            'thresholds' => LoyaltyService::TIERS,
        ]);
    }
}
