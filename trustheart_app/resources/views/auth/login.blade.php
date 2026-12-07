@extends('layouts.app')
@section('title', 'Member Login — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Welcome Back 💕</h1>
        <p class="auth-sub">Login to continue your love journey.</p>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label class="field-icon-wrap"><span class="field-icon">@include('partials.icon-mail')</span>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email Address" class="form-input"></label>
            <label class="field-icon-wrap"><span class="field-icon">@include('partials.icon-lock')</span>
                <input type="password" name="password" required placeholder="Password" class="form-input"></label>
            <div class="login-row">
                <label class="remember-me"><input type="checkbox" name="remember"> Remember Me</label>
                <a href="{{ route('password.request') }}" class="link-red">Forgot Password?</a>
            </div>
            <button class="btn btn-red btn-block btn-lg" type="submit">Login</button>
        </form>
        <p class="auth-foot">Don't have an account? <a href="{{ route('register') }}" class="link-red-bold">Register Now</a></p>
    </div>
</div>
@endsection
