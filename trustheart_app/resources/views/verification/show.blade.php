@extends('layouts.app')
@section('title', 'Face Verification — LoveConnect')
@section('content')
<div class="container-wide auth-wrap" style="padding-top:40px;">
    <div class="auth-card auth-card-wide">
        <h1 class="auth-title">Live Face Verification ✓</h1>
        <div class="alert alert-success">{{ $trustCopy }}</div>
        <p class="auth-sub">
            When you press start, your camera opens and you'll be asked to turn your head
            <strong>left, right, up and down</strong> in a randomised order. Only motion metadata is
            processed — <strong>static selfie uploads are never accepted</strong>.
        </p>

        <div x-data="livenessCapture" class="verify-stage">
            <video x-ref="video" playsinline muted class="verify-video"></video>

            <template x-if="status === 'idle'">
                <button class="btn btn-red btn-lg" @click="start()">Start Verification</button>
            </template>
            <template x-if="status === 'requesting'">
                <p class="auth-sub">Requesting camera access…</p>
            </template>
            <template x-if="status === 'challenging'">
                <div class="verify-challenge">
                    <p class="verify-direction">Now turn your head → <strong x-text="challenge[directionIndex]"></strong></p>
                    <p class="auth-sub">Frames captured: <span x-text="frames.length"></span></p>
                    <button class="btn btn-red" @click="submit()">Submit Capture</button>
                </div>
            </template>
            <template x-if="status === 'uploading'">
                <p class="auth-sub">Analysing liveness…</p>
            </template>
            <template x-if="status === 'done'">
                <div class="alert alert-success">🎉 Verified! Your face liveness badge is now active.</div>
            </template>
            <template x-if="error">
                <div class="alert alert-error" x-text="error"></div>
            </template>
        </div>

        <h2 class="auth-sub" style="margin-top:20px;"><strong>Your badges:</strong></h2>
        <div class="badge-row">
            @foreach (['email', 'phone', 'face', 'id', 'video'] as $type)
                <span class="trust-badge {{ $user->hasVerified(\App\Enums\VerificationType::from($type)) ? 'trust-badge-on' : '' }}">
                    {{ \App\Enums\VerificationType::from($type)->badgeCopy() }}
                </span>
            @endforeach
        </div>
    </div>
</div>
@endsection
