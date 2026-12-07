@extends('admin.layout')
@section('title', 'Loyalty & Rewards')
@section('subtitle', 'Points ledger and tier thresholds (F-WC12)')

@section('content')
<div class="admin-filters">
    @foreach ($thresholds as $tier => $threshold)
        <span class="admin-badge">{{ ucfirst($tier) }} ≥ {{ number_format($threshold) }} {{ __('pts') }}</span>
    @endforeach
</div>

<table class="admin-table">
    <thead><tr><th>{{ __('Member') }}</th><th>{{ __('Points') }}</th><th>{{ __('Type') }}</th><th>{{ __('Reference') }}</th><th>{{ __('Expires') }}</th><th>{{ __('When') }}</th></tr></thead>
    <tbody>
        @forelse ($ledger as $entry)
            <tr>
                <td>{{ $entry->user?->name ?? '—' }}</td>
                <td>{{ $entry->points > 0 ? '+' : '' }}{{ number_format($entry->points) }}</td>
                <td>{{ $entry->type }}</td>
                <td><code>{{ $entry->reference }}</code></td>
                <td>{{ $entry->expires_at?->format('Y-m-d') ?? '—' }}</td>
                <td>{{ $entry->created_at?->diffForHumans() }}</td>
            </tr>
        @empty
            <tr><td colspan="6">{{ __('No loyalty activity yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $ledger->links() }}
@endsection
