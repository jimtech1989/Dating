@extends('layouts.app')
@section('title', 'Trust Center — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0; max-width:860px;">
    <h1 class="section-title">🛡️ Trust Center</h1>
    <div class="about-card" style="margin-top:26px;">
        <h2 class="about-card-title">Verified real people only</h2>
        <p>Every profile with a ✓ has passed <strong>live face motion verification</strong> — members turn their
        head left, right, up and down in front of the camera while our AI liveness pipeline blocks screen
        replays, printed photos, masks and deepfakes. <strong>No static selfies accepted.</strong></p>
        <ul class="why-list">
            <li><span class="why-check">✓</span> Email ✓ · Phone ✓ · Face Liveness ✓ · ID ✓ · Video Call ✓ badges</li>
            <li><span class="why-check">✓</span> Device fingerprinting &amp; duplicate account detection</li>
            <li><span class="why-check">✓</span> Scam-phrase detection on every message (before it sends)</li>
            <li><span class="why-check">✓</span> External payment requests auto-flagged &amp; banned</li>
            <li><span class="why-check">✓</span> Human review queue + appeal flow</li>
            <li><span class="why-check">✓</span> 2FA, encryption at rest, signed media URLs</li>
        </ul>
    </div>
</div>
@endsection
