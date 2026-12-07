@extends('layouts.app')
@section('title', 'Forgot Password — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Forgot Password?</h1>
        <p class="auth-sub">Enter your email and we'll send you a reset link.</p>
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <input type="email" name="email" required placeholder="Email address" class="form-input form-input-plain">
            <button class="btn btn-red btn-block btn-lg" type="submit">Send Reset Link</button>
        </form>
    </div>
</div>
@endsection
