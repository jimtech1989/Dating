<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Wallet;
use App\Services\Wallet\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Wallet operations console (F-WC10): balances, ledger, audited adjustments
 * with dual-control reason capture.
 */
class WalletOpsController extends Controller
{
    public function __construct(private WalletService $wallet)
    {
    }

    public function index()
    {
        return view('admin.wallets.index', [
            'wallets' => Wallet::query()->with('user')->orderByDesc('updated_at')->paginate(30),
        ]);
    }

    public function adjust(Request $request, Wallet $wallet): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:-100000', 'max:100000'],
            'reason' => ['required', 'string', 'max:180'],
        ]);

        $this->wallet->apply(
            $wallet->user,
            $data['amount'],
            'admin_adjustment',
            'ADJ-'.$wallet->id.'-'.time(),
            $data['reason']
        );

        AuditLog::record('wallet.admin_adjustment', $request->user(), $wallet, [
            'meta' => ['amount' => $data['amount'], 'reason' => $data['reason']],
        ]);

        return back()->with('status', 'Wallet adjusted (audited).');
    }
}
