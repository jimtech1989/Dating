@extends('admin.layout')
@section('title', 'Wallet Operations')
@section('subtitle', 'Balances and audited adjustments (F-WC10)')

@section('content')
<table class="admin-table">
    <thead><tr><th>{{ __('Member') }}</th><th>{{ __('Currency') }}</th><th>{{ __('Balance (credits)') }}</th><th>{{ __('Updated') }}</th><th>{{ __('Adjust (audited)') }}</th></tr></thead>
    <tbody>
        @forelse ($wallets as $wallet)
            <tr>
                <td>{{ $wallet->user?->name ?? '—' }} <small>(#{{ $wallet->user_id }})</small></td>
                <td>{{ $wallet->currency }}</td>
                <td><strong>{{ number_format($wallet->balance_credits) }}</strong></td>
                <td>{{ $wallet->updated_at?->diffForHumans() }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.wallets.adjust', $wallet) }}" class="admin-inline-form">
                        @csrf
                        <input type="number" name="amount" placeholder="±" required>
                        <input type="text" name="reason" placeholder="{{ __('Reason (required)') }}" required maxlength="180">
                        <button type="submit">{{ __('Apply') }}</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">{{ __('No wallets yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $wallets->links() }}
@endsection
