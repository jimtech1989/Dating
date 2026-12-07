@extends('admin.layout')
@section('title', 'Tenant Audit Log')
@section('subtitle', 'Every tenant change is revision-tracked')

@section('content')
<a href="{{ route('admin.tenants') }}">← {{ __('Back to tenants') }}</a>

<table class="admin-table">
    <thead><tr><th>{{ __('When') }}</th><th>{{ __('Event') }}</th><th>{{ __('User') }}</th><th>{{ __('Meta') }}</th></tr></thead>
    <tbody>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at }}</td>
                <td><code>{{ $log->event }}</code></td>
                <td>{{ $log->user_id ?? '—' }}</td>
                <td><code>{{ json_encode($log->meta) }}</code></td>
            </tr>
        @empty
            <tr><td colspan="4">{{ __('No audit entries yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $logs->links() }}
@endsection
