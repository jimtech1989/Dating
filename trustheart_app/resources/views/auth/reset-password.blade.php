@extends('layouts.app')
@section('title', 'Reset Password — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Reset Password</h1>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" value="{{ old('email', $email ?? '') }}" required placeholder="Email address" class="form-input form-input-plain">
            <input type="password" name="password" required placeholder="New password (min 12 characters)" class="form-input form-input-plain">
            <input type="password" name="password_confirmation" required placeholder="Confirm new password" class="form-input form-input-plain">
            <button class="btn btn-red btn-block btn-lg" type="submit">Reset Password</button>
        </form>
    </div>
</div>
@endsection
