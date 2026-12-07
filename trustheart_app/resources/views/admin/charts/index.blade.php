@extends('admin.layout')
@section('title', 'Charts & Reports')
@section('subtitle', 'Histograms and distributions — date / country / currency / tenant filters, CSV export (F-CHART)')

@section('content')
<div class="admin-filters">
    <form method="GET" class="admin-filter-form">
        <input type="date" name="from" value="{{ $from }}">
        <input type="date" name="to" value="{{ $to }}">
        <select name="grain">
            @foreach (['day', 'week', 'month'] as $g)
                <option value="{{ $g }}" @selected($grain === $g)>{{ $g }}</option>
            @endforeach
        </select>
        <input type="text" name="country" value="{{ $filters['country'] ?? '' }}" placeholder="{{ __('Country') }}">
        <input type="text" name="currency" value="{{ $filters['currency'] ?? '' }}" placeholder="{{ __('Currency') }}">
        <button type="submit">{{ __('Apply filters') }}</button>
        <a href="{{ route('admin.charts.export', ['metric' => 'registrations']) }}">{{ __('CSV: registrations') }}</a>
        <a href="{{ route('admin.charts.export', ['metric' => 'messages']) }}">{{ __('CSV: messages') }}</a>
        <a href="{{ route('admin.charts.export', ['metric' => 'revenue']) }}">{{ __('CSV: revenue') }}</a>
    </form>
</div>

@foreach ($metrics as $name => $series)
    <h2 class="admin-section-title">{{ __(str_replace('_', ' ', ucfirst($name))) }}</h2>
    <table class="admin-table">
        <thead><tr><th>{{ __('Bucket') }}</th><th>{{ __('Value') }}</th></tr></thead>
        <tbody>
            @forelse ($series as $point)
                <tr><td>{{ $point['label'] }}</td><td>{{ number_format($point['value'], 2) }}</td></tr>
            @empty
                <tr><td colspan="2">{{ __('No data in range.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
@endforeach
@endsection
