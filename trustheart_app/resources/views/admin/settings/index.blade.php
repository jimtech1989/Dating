@extends('admin.layout')
@section('title', 'Settings')
@section('subtitle', 'Every platform value is a DB row — editable and revision-tracked (F-HARD)')

@section('content')
<div class="admin-filters">
    <form method="GET" class="admin-filter-form">
        <select name="group">
            <option value="">{{ __('All groups') }}</option>
            @foreach ($groups as $g)
                <option value="{{ $g }}" @selected($group === $g)>{{ $g }}</option>
            @endforeach
        </select>
        <button type="submit">{{ __('Filter') }}</button>
    </form>
</div>

<table class="admin-table">
    <thead>
        <tr><th>{{ __('Group') }}</th><th>{{ __('Key') }}</th><th>{{ __('Value') }}</th><th>{{ __('Public') }}</th><th></th></tr>
    </thead>
    <tbody>
        @forelse ($settings as $setting)
            <tr>
                <td>{{ $setting->group }}</td>
                <td><code>{{ $setting->key }}</code></td>
                <td>
                    <form method="POST" action="{{ route('admin.settings.update', $setting) }}" class="admin-inline-form">
                        @csrf @method('PUT')
                        <input type="text" name="value" value="{{ $setting->value }}" maxlength="5000">
                        <button type="submit">{{ __('Save') }}</button>
                    </form>
                </td>
                <td>{{ $setting->public ? '✓' : '—' }}</td>
                <td>{{ $setting->updated_at?->diffForHumans() }}</td>
            </tr>
        @empty
            <tr><td colspan="5">{{ __('No settings yet.') }}</td></tr>
        @endforelse
    </tbody>
</table>
{{ $settings->links() }}

<h2 class="admin-section-title">{{ __('Translations (DB-driven UI strings)') }}</h2>
<form method="POST" action="{{ route('admin.settings.translations') }}" class="admin-filter-form">
    @csrf
    <input type="text" name="locale" placeholder="{{ __('Locale (en, sw, ar)') }}" required maxlength="5">
    <input type="text" name="key" placeholder="{{ __('Key') }}" required maxlength="150">
    <input type="text" name="value" placeholder="{{ __('Value') }}" required maxlength="5000">
    <button type="submit">{{ __('Save translation') }}</button>
</form>

<table class="admin-table">
    <thead><tr><th>{{ __('Locale') }}</th><th>{{ __('Key') }}</th><th>{{ __('Value') }}</th></tr></thead>
    <tbody>
        @foreach ($translations as $t)
            <tr><td>{{ $t->locale }}</td><td><code>{{ $t->key }}</code></td><td>{{ $t->value }}</td></tr>
        @endforeach
    </tbody>
</table>
@endsection
