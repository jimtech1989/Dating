@extends('install.layout')
@section('title', 'Step 4 — Admin Account')
@section('content')
    <h1 class="installer-h1">Step 4 · Admin Account</h1>
    <p class="installer-p">Create the super-admin account. Password must be at least 12 characters with letters, numbers and symbols.</p>
    <form class="installer-form" method="POST" action="{{ route('install.store', ['step' => 4]) }}">
        @csrf
        <label>Name <input name="admin_name" value="{{ old('admin_name') }}" required></label>
        <label>Email <input type="email" name="admin_email" value="{{ old('admin_email') }}" required></label>
        <div class="grid-2">
            <label>Password <input type="password" name="admin_password" required minlength="12"></label>
            <label>Confirm password <input type="password" name="admin_password_confirmation" required minlength="12"></label>
        </div>
        <div class="installer-actions">
            <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 3]) }}">← Back</a>
            <button class="btn btn-red" type="submit">Continue →</button>
        </div>
    </form>
@endsection
