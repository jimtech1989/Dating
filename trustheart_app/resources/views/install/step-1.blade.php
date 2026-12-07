@extends('install.layout')
@section('title', 'Step 1 — Requirements')
@section('content')
    <h1 class="installer-h1">Step 1 · Server Requirements</h1>
    <p class="installer-p">PHP 8.2+, required extensions, writable folders and the split-install layout (public_html webroot, app above the webroot).</p>
    <div class="installer-form">
        @foreach ($requirements as $check)
            <div class="check-row">
                <span>{{ $check['name'] }}</span>
                <span class="{{ $check['ok'] ? 'check-ok' : 'check-bad' }}">{{ $check['ok'] ? '✓ OK' : '✕ '.$check['detail'] }}</span>
            </div>
        @endforeach
    </div>
    <div class="installer-actions">
        <a class="btn btn-outline-red" href="{{ route('install.welcome') }}">← Back</a>
        <a class="btn btn-red" href="{{ route('install.step', ['step' => 2]) }}">Continue →</a>
    </div>
@endsection
