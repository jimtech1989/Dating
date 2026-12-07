@extends('admin.layout')
@section('title', 'Referral Programme')
@section('subtitle', 'Codes, attribution and rewards (F-WC11)')

@section('content')
<div class="admin-filters">
    <span class="admin-badge">{{ __('Issued') }}: {{ $stats['issued'] }}</span>
    <span class="admin-badge">{{ __('Joined') }}: {{ $stats['joined'] }}</span>
    <span class="admin-badge">{{ __('Rewarded') }}: {{ $stats['rewarded'] }}</span>
    <span class="admin-badge">{{ __('Credits paid') }}: {{ number_format($stats['credits']) }}</span>
</div>

<table class="admin-table">
    <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Referrer') }}</th><th>{{ __('Referred') }}</th><th>{{ __('Status') }}</th><th>{{ __('Reward') }}</th><th>{{ __('Created') }}</th></tr></thead>
    <tbody>
        @forelse ($referrals as $referral)
            <tr>
                <td><code>{{ $referral->code }}</code></td>
                <td>{{ $referral->referrer?->name ?? '—' }}</td>
                <td>{{ $referral->referred?->name ?? '—' }}</td>
                <td>{{ $referral->status }}</td>
                <td>{{ number_format($referral->reward_credits) }}</td>
                <td>{{ $referral->created_at?->diffForHumans() }}</td>
            </tr>
        @empty
            <tr><td colspan="6">{{ __('No referrals yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $referrals->links() }}
@endsection
