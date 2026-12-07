@extends('install.layout')
@section('title', 'Step 3 — App Settings')
@section('content')
    <h1 class="installer-h1">Step 3 · App Settings</h1>
    <p class="installer-p">Brand name, URL, timezone (Africa/Nairobi default), locale (EN/SW) and default currency (KES).</p>
    <form class="installer-form" method="POST" action="{{ route('install.store', ['step' => 3]) }}">
        @csrf
        <label>App name <input name="app_name" value="{{ old('app_name', $data['app_name'] ?? 'LoveConnect') }}" required></label>
        <label>App URL <input name="app_url" value="{{ old('app_url', $data['app_url'] ?? '') }}" placeholder="https://loveconnect.example.com" required></label>
        <div class="grid-2">
            <label>Timezone
                <select name="app_timezone">
                    @foreach (['Africa/Nairobi','Africa/Lagos','Africa/Accra','Africa/Johannesburg','Europe/London','America/Toronto','America/New_York','Asia/Dubai','Australia/Sydney'] as $tz)
                        <option value="{{ $tz }}" @selected(old('app_timezone', $data['app_timezone'] ?? 'Africa/Nairobi') === $tz)>{{ $tz }}</option>
                    @endforeach
                </select>
            </label>
            <label>Locale
                <select name="app_locale">
                    <option value="en" @selected(old('app_locale', $data['app_locale'] ?? 'en') === 'en')>English</option>
                    <option value="sw" @selected(old('app_locale', $data['app_locale'] ?? '') === 'sw')>Kiswahili</option>
                </select>
            </label>
        </div>
        <label>Default currency
            <select name="app_currency">
                @foreach (['KES','USD','EUR','GBP'] as $c)
                    <option value="{{ $c }}" @selected(old('app_currency', $data['app_currency'] ?? 'KES') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </label>
        <div class="installer-actions">
            <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 2]) }}">← Back</a>
            <button class="btn btn-red" type="submit">Continue →</button>
        </div>
    </form>
@endsection
