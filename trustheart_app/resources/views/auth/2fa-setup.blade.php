@extends('layouts.app')
@section('title', 'Enable 2FA — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Two-Factor Authentication 🔐</h1>
        <p class="auth-sub">Scan the QR code with Google Authenticator or Authy, then enter the 6-digit code.</p>
        <div class="twofa-qr" aria-hidden="true">
            <img src="data:image/svg+xml;base64,{{ base64_encode($qrCodeSvg ?? '<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'160\' height=\'160\'><rect width=\'160\' height=\'160\' fill=\'#fff\'/><text x=\'80\' y=\'85\' text-anchor=\'middle\' font-size=\'12\' fill=\'#22293A\'>QR: '.e($secret ?? '').'</text></svg>') }}" alt="2FA QR code">
        </div>
        <p class="auth-sub">Secret key: <code>{{ $secret }}</code></p>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('2fa.enable') }}">
            @csrf
            <input type="text" name="code" maxlength="6" required placeholder="123456" class="form-input form-input-plain otp-input">
            <button class="btn btn-red btn-block btn-lg" type="submit">Enable 2FA</button>
        </form>
    </div>
</div>
@endsection
