@extends('layouts.app')
@section('title', 'Verify Your Phone — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Verify Your Phone 📱</h1>
        <p class="auth-sub">We sent a 6-digit code to your phone. Enter it below.</p>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <input type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required placeholder="123456" class="form-input form-input-plain otp-input" autofocus>
            <button class="btn btn-red btn-block btn-lg" type="submit">Verify</button>
        </form>
        <form method="POST" action="{{ route('otp.resend') }}" class="auth-foot">@csrf
            <button class="link-red-bold" type="submit" style="background:none;border:none;cursor:pointer;">Resend code</button>
        </form>
    </div>
</div>
@endsection
