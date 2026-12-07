@extends('install.layout')
@section('title', 'Step 7 — Connection Tests')
@section('content')
    <h1 class="installer-h1">Step 7 · Test Email &amp; SMS</h1>
    <p class="installer-p">Send a test email and test SMS to confirm your provider credentials work before locking the installer.</p>
    <div class="installer-form">
        <div class="check-row">
            <span>Test email to admin address</span>
            <button class="btn btn-outline-red btn-sm" type="button" onclick="fetch('{{ route('install.test', ['type' => 'mail']) }}', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}}).then(r=>r.json()).then(d=>alert(d.message))">Send test email</button>
        </div>
        <div class="check-row">
            <span>Test SMS to admin phone</span>
            <button class="btn btn-outline-red btn-sm" type="button" onclick="fetch('{{ route('install.test', ['type' => 'sms']) }}', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}}).then(r=>r.json()).then(d=>alert(d.message))">Send test SMS</button>
        </div>
        <div class="check-row">
            <span>Database connection</span>
            <button class="btn btn-outline-red btn-sm" type="button" onclick="fetch('{{ route('install.test', ['type' => 'database']) }}', {method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}}).then(r=>r.json()).then(d=>alert(d.message))">Test connection</button>
        </div>
    </div>
    <div class="installer-actions">
        <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 6]) }}">← Back</a>
        <a class="btn btn-red" href="{{ route('install.step', ['step' => 8]) }}">Continue →</a>
    </div>
@endsection
