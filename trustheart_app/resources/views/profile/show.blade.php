@extends('layouts.app')
@section('title', $member->name.' — LoveConnect')
@section('content')
<div class="container-wide" style="padding:44px 0;">
    <div class="about-grid" style="grid-template-columns: 340px 1fr;">
        <div class="about-photo-card">
            @if ($member->photos->isNotEmpty())
                <img src="{{ asset('images/member-mary.jpg') }}" alt="{{ $member->name }}">
            @else
                <div style="background:#FBE3E7; height:100%;"></div>
            @endif
        </div>
        <div class="about-card">
            <h1 class="about-card-title" style="font-size:26px;">
                {{ $member->name }}, {{ $member->age() ?? '—' }}
                @if ($member->isFaceVerified())
                    <span class="trust-badge trust-badge-on">Face Liveness ✓</span>
                @endif
            </h1>
            <p class="member-city" style="justify-content:flex-start;">📍 {{ $member->city }}, {{ $member->country }}</p>
            <p>{{ $member->profile->bio ?? 'This member prefers to let their photos do the talking.' }}</p>
            <div class="badge-row">
                @foreach ($member->verifications as $verification)
                    <span class="trust-badge {{ $verification->status->value === 'approved' ? 'trust-badge-on' : '' }}">
                        {{ $verification->type->badgeCopy() }}
                    </span>
                @endforeach
            </div>
            <div style="display:flex; gap:10px; margin-top:16px;">
                <form method="POST" action="{{ route('like', $member) }}">@csrf
                    <button class="btn btn-red" type="submit">Like ❤</button></form>
                <a class="btn btn-outline-red" href="{{ route('chat.start', $member) }}">Message</a>
                <form method="POST" action="{{ route('block', $member) }}">@csrf
                    <button class="btn btn-outline-red" type="submit">Block</button></form>
            </div>
            <p class="chat-safety-note" style="margin-top:16px;">🛡️ Never send money to anyone you haven't met. Report suspicious behaviour instantly.</p>
        </div>
    </div>
</div>
@endsection
