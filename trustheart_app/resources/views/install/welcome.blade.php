@extends('install.layout')
@section('title', 'Welcome')
@section('content')
    <h1 class="installer-h1">Welcome to LoveConnect 💕</h1>
    <p class="installer-p">
        This wizard will set up your dating platform in 8 quick steps: requirements check,
        database, app settings, admin account, payment gateways, AI/SMS/email providers,
        connection tests and finish. Secrets are encrypted at rest and the installer locks
        itself after completion.
    </p>
    <div class="installer-actions">
        <span></span>
        <a class="btn btn-red" href="{{ route('install.step', ['step' => 1]) }}">Start Installation →</a>
    </div>
@endsection
