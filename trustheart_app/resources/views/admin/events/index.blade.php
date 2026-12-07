@extends('admin.layout')
@section('title', 'Events')
@section('subtitle', 'Event calendar and attendance (F-WC3)')

@section('content')
<table class="admin-table">
    <thead><tr><th>{{ __('Event') }}</th><th>{{ __('Type') }}</th><th>{{ __('City') }}</th><th>{{ __('Starts') }}</th><th>{{ __('Going') }}/{{ __('Capacity') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
    <tbody>
        @forelse ($events as $event)
            <tr>
                <td><strong>{{ $event->title }}</strong></td>
                <td>{{ $event->type }}</td>
                <td>{{ $event->city }}, {{ $event->country }}</td>
                <td>{{ $event->starts_at?->format('Y-m-d H:i') }}</td>
                <td>{{ $event->rsvps_count }}/{{ $event->capacity }}</td>
                <td>{{ $event->status }}</td>
                <td>
                    @if ($event->status === 'draft')
                        <form method="POST" action="{{ route('admin.events.publish', $event) }}">
                            @csrf
                            <button type="submit">{{ __('Publish') }}</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">{{ __('No events yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $events->links() }}
@endsection
