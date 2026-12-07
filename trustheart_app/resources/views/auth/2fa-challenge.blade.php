@extends('layouts.app')
@section('title', '2FA Challenge — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Enter Your Code 🔐</h1>
        <p class="auth-sub">Open your authenticator app and enter the 6-digit code (or a recovery code).</p>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('2fa.confirm') }}">
            @csrf
            <input type="text" name="code" required placeholder="Authenticator code" class="form-input form-input-plain otp-input">
            <button class="btn btn-red btn-block btn-lg" type="submit">Verify</button>
        </form>
    </div>
</div>
@endsection
