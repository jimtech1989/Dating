@extends('layouts.app')
@section('title', 'Create Account — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card auth-card-wide">
        <h1 class="auth-title">Join LoveConnect 💖</h1>
        <p class="auth-sub">Verified real people only — live face-motion verification, no static selfies.</p>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('register.store') }}" class="auth-grid">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Full name" class="form-input form-input-plain">
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="Email address" class="form-input form-input-plain">
            <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="Phone (e.g. +254712345678)" class="form-input form-input-plain">
            <input type="password" name="password" required placeholder="Password (min 12 characters)" class="form-input form-input-plain">
            <input type="password" name="password_confirmation" required placeholder="Confirm password" class="form-input form-input-plain">
            <input type="date" name="dob" value="{{ old('dob') }}" required class="form-input form-input-plain" aria-label="Date of birth">
            <select name="gender" required class="form-input form-input-plain">
                <option value="">I am a…</option>
                @foreach ($genders as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <select name="orientation" required class="form-input form-input-plain">
                <option value="">Orientation…</option>
                @foreach ($orientations as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="country" value="{{ old('country', 'KE') }}" required maxlength="2" placeholder="Country code (e.g. KE)" class="form-input form-input-plain">
            <input type="text" name="city" value="{{ old('city') }}" placeholder="City" class="form-input form-input-plain">
            <label class="remember-me auth-consent"><input type="checkbox" name="terms" required> I am 18+ and agree to the <a href="{{ route('terms') }}" class="link-red">Terms</a> and <a href="{{ route('privacy') }}" class="link-red">Privacy Policy</a>.</label>
            <button class="btn btn-red btn-block btn-lg" type="submit">Create My Account</button>
        </form>
        <p class="auth-foot">Already a member? <a href="{{ route('login') }}" class="link-red-bold">Login</a></p>
    </div>
</div>
@endsection
