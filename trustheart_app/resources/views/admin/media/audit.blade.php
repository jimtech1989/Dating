@extends('admin.layout')
@section('title', 'Media Audit Log')
@section('subtitle', 'Every media action is recorded')

@section('content')
<a href="{{ route('admin.media') }}">← {{ __('Back to media library') }}</a>

<table class="admin-table">
    <thead><tr><th>{{ __('When') }}</th><th>{{ __('Event') }}</th><th>{{ __('Meta') }}</th></tr></thead>
    <tbody>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at }}</td>
                <td><code>{{ $log->event }}</code></td>
                <td><code>{{ json_encode($log->meta) }}</code></td>
            </tr>
        @empty
            <tr><td colspan="3">{{ __('No media audit entries yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $logs->links() }}
@endsection
