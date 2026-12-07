@extends('admin.layout')
@section('title', 'Trigger Console')
@section('subtitle', '150 events × SMS / Email / WhatsApp — toggle and edit every message (F-TRG)')

@section('content')
<div class="admin-filters">
    <form method="GET" class="admin-filter-form">
        <input type="text" name="q" value="{{ $q }}" placeholder="{{ __('Search event key…') }}">
        <select name="channel">
            <option value="">{{ __('All channels') }}</option>
            @foreach (['email', 'sms', 'whatsapp', 'push'] as $ch)
                <option value="{{ $ch }}" @selected($channel === $ch)>{{ $ch }}</option>
            @endforeach
        </select>
        <button type="submit">{{ __('Filter') }}</button>
    </form>
</div>

<table class="admin-table">
    <thead>
        <tr><th>{{ __('Event') }}</th><th>{{ __('Channel') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Body') }}</th><th>{{ __('Delay') }}</th><th>{{ __('Enabled') }}</th><th>{{ __('v') }}</th></tr>
    </thead>
    <tbody>
        @forelse ($triggers as $trigger)
            <tr>
                <td><code>{{ $trigger->event_key }}</code></td>
                <td>{{ $trigger->channel }}</td>
                <td colspan="2">
                    <form method="POST" action="{{ route('admin.triggers.update', $trigger) }}" class="admin-inline-form">
                        @csrf @method('PUT')
                        <input type="text" name="content[subject]" value="{{ $trigger->content['subject'] ?? '' }}" maxlength="180">
                        <input type="text" name="content[body]" value="{{ $trigger->content['body'] ?? '' }}" maxlength="4000">
                        <input type="number" name="delay_minutes" value="{{ $trigger->delay_minutes }}" min="0" max="10080" style="width:7rem">
                        <button type="submit">{{ __('Save') }}</button>
                    </form>
                </td>
                <td>{{ $trigger->delay_minutes }}m</td>
                <td>
                    <form method="POST" action="{{ route('admin.triggers.bulk') }}">
                        @csrf
                        <input type="hidden" name="event_key" value="{{ $trigger->event_key }}">
                        <input type="hidden" name="enabled" value="{{ $trigger->enabled ? 0 : 1 }}">
                        <button type="submit">{{ $trigger->enabled ? __('On') : __('Off') }}</button>
                    </form>
                </td>
                <td>{{ $trigger->version }}</td>
            </tr>
        @empty
            <tr><td colspan="7">{{ __('No triggers — run TriggerSeeder.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $triggers->links() }}
@endsection
