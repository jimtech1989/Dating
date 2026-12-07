@extends('layouts.app')
@section('title', 'Payment Status — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Payment {{ ucfirst($status) }}</h1>
        <p class="auth-sub">
            @if ($status === 'success' || $status === 'completed')
                🎉 Thank you! Your credits/subscription have been added to your account.
            @else
                We're confirming your payment with the provider. You'll get a notification (and email/SMS receipt) as soon as it clears.
            @endif
        </p>
        <a class="btn btn-red btn-block" href="{{ route('chat') }}">Go to Messages →</a>
    </div>
</div>
@endsection
