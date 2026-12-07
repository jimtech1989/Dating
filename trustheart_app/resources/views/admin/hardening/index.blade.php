@extends('admin.layout')
@section('title', 'Security Hardening')
@section('subtitle', 'Live audit of env, files, database and headers (F-SEC2)')

@section('content')
<div class="admin-hardening-score">
    <h2>{{ __('Hardening score') }}: {{ $audit['score'] }}/100</h2>
</div>

<table class="admin-table">
    <thead><tr><th>{{ __('Status') }}</th><th>{{ __('Check') }}</th><th>{{ __('Detail') }}</th></tr></thead>
    <tbody>
        @foreach ($audit['findings'] as $finding)
            <tr>
                <td>{{ $finding['level'] === 'ok' ? '✅' : '⚠️' }}</td>
                <td>{{ $finding['check'] }}</td>
                <td>{{ $finding['detail'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h2 class="admin-section-title">{{ __('IP blocks') }}</h2>
<form method="POST" action="{{ route('admin.hardening.block') }}" class="admin-filter-form">
    @csrf
    <input type="text" name="ip" placeholder="{{ __('IP address') }}" required maxlength="45">
    <input type="text" name="reason" placeholder="{{ __('Reason') }}" maxlength="180">
    <button type="submit">{{ __('Block IP') }}</button>
</form>

<table class="admin-table">
    <thead><tr><th>{{ __('IP') }}</th><th>{{ __('Reason') }}</th><th>{{ __('Status') }}</th><th>{{ __('Blocked') }}</th><th></th></tr></thead>
    <tbody>
        @forelse ($blocks as $block)
            <tr>
                <td>{{ $block->ip }}</td>
                <td>{{ $block->reason }}</td>
                <td>{{ $block->active ? __('Active') : __('Lifted') }}</td>
                <td>{{ $block->created_at?->diffForHumans() }}</td>
                <td>
                    @if ($block->active)
                        <form method="POST" action="{{ route('admin.hardening.unblock', $block) }}">
                            @csrf
                            <button type="submit">{{ __('Unblock') }}</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">{{ __('No blocked IPs.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $blocks->links() }}
@endsection
