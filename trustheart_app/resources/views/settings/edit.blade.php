@extends('layouts.app')
@section('title', 'Settings — LoveConnect')
@section('content')
<div class="container-wide auth-wrap" style="padding-top:40px;">
    <div class="auth-card auth-card-wide">
        <h1 class="auth-title">Settings ⚙️</h1>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('settings.update') }}" class="auth-grid">
            @csrf
            @method('PUT')
            <select name="locale" class="form-input form-input-plain">
                <option value="en" @selected($user->locale === 'en')>English</option>
                <option value="sw" @selected($user->locale === 'sw')>Kiswahili</option>
            </select>
            <input name="currency" value="{{ $user->currency }}" maxlength="3" placeholder="Currency (KES)" class="form-input form-input-plain">
            <input name="timezone" value="{{ $user->timezone }}" placeholder="Timezone" class="form-input form-input-plain">
            <button class="btn btn-red" type="submit">Save settings</button>
        </form>

        <h2 class="auth-sub" style="margin-top:22px;"><strong>Your data (GDPR / Kenya DPA 2019)</strong></h2>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <form method="POST" action="{{ route('settings.export') }}">@csrf
                <button class="btn btn-outline-red" type="submit">Export my data</button></form>
            <form method="POST" action="{{ route('settings.destroy') }}" onsubmit="return confirm('Delete your account? This cannot be undone after the 30-day grace period.');">@csrf
                @method('DELETE')
                <input type="hidden" name="confirm" value="DELETE">
                <button class="btn btn-outline-red" type="submit">Delete account</button></form>
        </div>
    </div>
</div>
@endsection
