@extends('install.layout')
@section('title', 'Step 2 — Database')
@section('content')
    <h1 class="installer-h1">Step 2 · MariaDB Database</h1>
    <p class="installer-p">Enter your database credentials. We'll test the live connection before continuing.</p>
    <form class="installer-form" method="POST" action="{{ route('install.store', ['step' => 2]) }}">
        @csrf
        <div class="grid-2">
            <label>Host <input name="db_host" value="{{ old('db_host', $data['db_host'] ?? '127.0.0.1') }}" required></label>
            <label>Port <input name="db_port" value="{{ old('db_port', $data['db_port'] ?? '3306') }}" required></label>
        </div>
        <div class="grid-2">
            <label>Database name <input name="db_database" value="{{ old('db_database', $data['db_database'] ?? '') }}" required></label>
            <label>Username <input name="db_username" value="{{ old('db_username', $data['db_username'] ?? '') }}" required></label>
        </div>
        <label>Password <input type="password" name="db_password"></label>
        <div class="installer-actions">
            <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 1]) }}">← Back</a>
            <button class="btn btn-red" type="submit">Test &amp; Continue →</button>
        </div>
    </form>
@endsection
