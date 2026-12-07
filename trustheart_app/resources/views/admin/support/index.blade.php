@extends('admin.layout')
@section('title', 'Support Desk')
@section('subtitle', 'Ticket queue with SLA timers (F-WC27)')

@section('content')
@if ($breaching->isNotEmpty())
    <div class="admin-alert">{{ __(':count tickets are breaching the first-response SLA.', ['count' => $breaching->count()]) }}</div>
@endif

<div class="admin-filters">
    <form method="GET" class="admin-filter-form">
        <select name="status">
            @foreach (['', 'open', 'in_progress', 'resolved'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s ?: __('All') }}</option>
            @endforeach
        </select>
        <button type="submit">{{ __('Filter') }}</button>
    </form>
</div>

<table class="admin-table">
    <thead><tr><th>#</th><th>{{ __('Subject') }}</th><th>{{ __('Category') }}</th><th>{{ __('Priority') }}</th><th>{{ __('Status') }}</th><th>{{ __('Opened') }}</th><th></th></tr></thead>
    <tbody>
        @forelse ($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->subject }}</td>
                <td>{{ $ticket->category }}</td>
                <td>{{ $ticket->priority }}</td>
                <td>{{ $ticket->status }}</td>
                <td>{{ $ticket->created_at?->diffForHumans() }}</td>
                <td>
                    @if ($ticket->status !== 'resolved')
                        <form method="POST" action="{{ route('admin.support.resolve', $ticket) }}" class="admin-inline-form">
                            @csrf
                            <input type="text" name="body" placeholder="{{ __('Reply…') }}" maxlength="5000">
                            <button type="submit" formaction="{{ route('admin.support.reply', $ticket) }}">{{ __('Reply') }}</button>
                            <button type="submit" formaction="{{ route('admin.support.resolve', $ticket) }}">{{ __('Resolve') }}</button>
                        </form>
                    @else
                        {{ __('First response') }}: {{ $ticket->first_response_at?->diffForHumans() ?? '—' }}
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">{{ __('No support tickets.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $tickets->links() }}
@endsection
