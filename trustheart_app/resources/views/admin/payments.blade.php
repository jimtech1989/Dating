@extends('admin.layout')
@section('title', 'Payments')
@section('content')
    <h1 class="installer-h1">Transactions</h1>
    <table class="admin-table">
        <thead><tr><th>ID</th><th>User</th><th>Package</th><th>Gateway</th><th>Amount</th><th>Currency</th><th>KES canonical</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach ($transactions as $transaction)
            <tr>
                <td>{{ $transaction->id }}</td>
                <td>{{ $transaction->user?->name }}</td>
                <td>{{ $transaction->purchase?->package?->name }}</td>
                <td>{{ $transaction->gateway }}</td>
                <td>{{ number_format((float) $transaction->amount, 2) }}</td>
                <td>{{ $transaction->currency }}</td>
                <td>{{ number_format((float) $transaction->canonical_amount_kes, 2) }}</td>
                <td>{{ $transaction->status->label() }}</td>
                <td>
                    @if ($transaction->status->value === 'completed')
                        <form method="POST" action="{{ route('admin.payments.refund', $transaction) }}">@csrf
                            <button class="btn btn-outline-red btn-sm" type="submit"
                                onclick="return confirm('Issue refund?')">Refund</button></form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $transactions->links() }}</div>
@endsection
