@extends('admin.layout')
@section('title', 'Moderation Queue')
@section('subtitle', 'Triage, claim and act on cases (F-WC25)')

@section('content')
@if ($breaching->isNotEmpty())
    <div class="admin-alert">{{ __(':count cases are breaching the 24h first-action SLA.', ['count' => $breaching->count()]) }}</div>
@endif

<div class="admin-filters">
    <form method="GET" class="admin-filter-form">
        <select name="status">
            @foreach (['open', 'in_review', 'resolved', 'all'] as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit">{{ __('Filter') }}</button>
    </form>
</div>

<table class="admin-table">
    <thead><tr><th>#</th><th>{{ __('Subject') }}</th><th>{{ __('Category') }}</th><th>{{ __('Severity') }}</th><th>{{ __('Status') }}</th><th>{{ __('Assignee') }}</th><th>{{ __('Actions') }}</th></tr></thead>
    <tbody>
        @forelse ($cases as $case)
            <tr>
                <td>{{ $case->id }}</td>
                <td><code>{{ class_basename($case->subject_type) }} #{{ $case->subject_id }}</code></td>
                <td>{{ $case->category }}</td>
                <td>{{ $case->severity }}</td>
                <td>{{ $case->status }}{{ $case->resolution ? ' → '.$case->resolution : '' }}</td>
                <td>{{ $case->assignee?->name ?? '—' }}</td>
                <td>
                    @if ($case->status === 'open')
                        <form method="POST" action="{{ route('admin.moderation.claim', $case) }}">
                            @csrf
                            <button type="submit">{{ __('Claim') }}</button>
                        </form>
                    @elseif ($case->status === 'in_review')
                        <form method="POST" action="{{ route('admin.moderation.act', $case) }}" class="admin-inline-form">
                            @csrf
                            <select name="action">
                                @foreach (['dismiss', 'warn', 'remove_content', 'shadow_ban', 'temp_ban', 'perm_ban', 'escalate'] as $action)
                                    <option value="{{ $action }}">{{ $action }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="notes" placeholder="{{ __('Notes') }}" maxlength="2000">
                            <button type="submit">{{ __('Apply') }}</button>
                        </form>
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">{{ __('Moderation queue is clear.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $cases->links() }}
@endsection
