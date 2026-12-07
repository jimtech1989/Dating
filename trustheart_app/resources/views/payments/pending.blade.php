@extends('layouts.app')
@section('title', 'Complete Your Payment — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Complete Your Payment 💳</h1>
        <p class="auth-sub">{{ $charge['message'] ?? 'Follow the prompt on your device / complete the checkout to finish.' }}</p>
        @if (! empty($charge['client_secret']))
            <p class="auth-sub">Client secret (for embedded checkout): <code>{{ \Illuminate\Support\Str::limit($charge['client_secret'], 40) }}</code></p>
        @endif
        <a class="btn btn-red btn-block" href="{{ route('payments.return') }}">I've completed payment →</a>
    </div>
</div>
@endsection
