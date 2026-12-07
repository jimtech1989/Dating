<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Transaction;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::query()->with(['user', 'purchase.package']);

        if ($request->filled('gateway')) {
            $query->where('gateway', $request->input('gateway'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return view('admin.payments', [
            'transactions' => $query->latest()->paginate(25)->withQueryString(),
        ]);
    }

    public function refund(Request $request, Transaction $transaction, PaymentManager $payments)
    {
        $request->validate(['amount' => 'nullable|numeric|min:0']);

        $payments->driver($transaction->gateway)->refund($transaction, $request->input('amount'));

        $transaction->update([
            'status' => \App\Enums\TransactionStatus::Refunded,
            'refunded_amount' => $request->input('amount') ?? $transaction->amount,
            'refunded_at' => now(),
        ]);

        AuditLog::record('admin.payment.refunded', $request->user(), $transaction);

        return back()->with('status', 'Refund issued.');
    }

    /** Gateway reconciliation report (canonical KES vs gateway settlement). */
    public function reports(Request $request)
    {
        $rows = Transaction::query()
            ->where('status', \App\Enums\TransactionStatus::Completed)
            ->whereBetween('created_at', [
                $request->input('from', now()->startOfMonth()),
                $request->input('to', now()),
            ])
            ->selectRaw('gateway, currency, count(*) as total_count, sum(amount) as total_amount, sum(canonical_amount_kes) as total_kes')
            ->groupBy('gateway', 'currency')
            ->get();

        return view('admin.reports', ['rows' => $rows]);
    }
}
