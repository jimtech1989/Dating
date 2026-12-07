@extends('layouts.app')
@section('title', 'Notifications — LoveConnect')
@section('content')
<div class="container-wide" style="padding:40px 0;">
    <div class="section-heading-row"><h2 class="section-title">Notifications 🔔</h2></div>
    <div class="auth-card auth-card-wide" style="margin:24px auto;">
        @forelse ($notifications as $notification)
            <div class="check-row">
                <span>
                    <strong>{{ $notification->title }}</strong><br>
                    <small style="color:#6B7280;">{{ $notification->body }}</small>
                </span>
                <small style="color:#6B7280;">{{ $notification->created_at->diffForHumans() }}</small>
            </div>
        @empty
            <p class="auth-sub">You're all caught up! 🎉</p>
        @endforelse
        <div style="margin-top:16px;">{{ $notifications->links() }}</div>
    </div>
</div>
@endsection
