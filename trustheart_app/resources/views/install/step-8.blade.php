@extends('install.layout')
@section('title', 'Step 8 — Finish')
@section('content')
    <h1 class="installer-h1">Step 8 · Finish Installation</h1>
    <p class="installer-p">
        Clicking finish writes your <code>.env</code>, generates <code>APP_KEY</code>, runs migrations + seeders,
        creates the admin account, encrypts your secrets into the settings store and locks this installer
        (<code>storage/app/install.lock</code>).
    </p>
    <div class="check-row"><span>Database configured</span><span class="check-ok">✓</span></div>
    <div class="check-row"><span>Admin account ready</span><span class="check-ok">✓</span></div>
    <div class="check-row"><span>Secrets will be encrypted at rest</span><span class="check-ok">✓</span></div>
    <form method="POST" action="{{ route('install.finish') }}">
        @csrf
        <div class="installer-actions">
            <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 7]) }}">← Back</a>
            <button class="btn btn-red btn-lg" type="submit">Install LoveConnect Now 💕</button>
        </div>
    </form>
@endsection
