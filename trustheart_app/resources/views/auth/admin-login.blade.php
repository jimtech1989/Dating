@extends('layouts.app')
@section('title', 'Administration Console — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Administration Console</h1>
        <p class="auth-sub">Staff sign-in — all access is logged.</p>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label class="field-icon-wrap"><span class="field-icon">@include('partials.icon-mail')</span>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Staff Email" class="form-input" autocomplete="username"></label>
            <label class="field-icon-wrap"><span class="field-icon">@include('partials.icon-lock')</span>
                <input type="password" name="password" required placeholder="Password" class="form-input" autocomplete="current-password"></label>
            <div class="login-row">
                <label class="remember-me"><input type="checkbox" name="remember"> Remember Me</label>
                <a href="{{ route('password.request') }}" class="link-red">Forgot Password?</a>
            </div>
            <button class="btn btn-red btn-block btn-lg" type="submit">Sign in to Console</button>
        </form>
        <p class="auth-foot"><a href="{{ route('home') }}" class="link-red-bold">← Back to LoveConnect</a></p>
    </div>
</div>
@endsection
