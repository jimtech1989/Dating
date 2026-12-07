@extends('install.layout')
@section('title', 'Step 6 — AI, SMS & Email')
@section('content')
    <h1 class="installer-h1">Step 6 · AI, SMS &amp; Email Providers</h1>
    <p class="installer-p">Paste keys for the providers you'll enable (20 AI adapters, 20 SMS drivers, 20 email providers — all toggleable in admin).</p>
    <form class="installer-form" method="POST" action="{{ route('install.store', ['step' => 6]) }}">
        @csrf
        <label>OpenAI API key <input type="password" name="openai_api_key"></label>
        <div class="grid-2">
            <label>Africa's Talking username <input name="africastalking_username" value="{{ old('africastalking_username') }}"></label>
            <label>Africa's Talking API key <input type="password" name="africastalking_api_key"></label>
        </div>
        <div class="grid-2">
            <label>Twilio SID <input name="twilio_sid" value="{{ old('twilio_sid') }}"></label>
            <label>Twilio auth token <input type="password" name="twilio_token"></label>
        </div>
        <div class="grid-2">
            <label>Mail SMTP host <input name="mail_host" value="{{ old('mail_host', 'smtp.hostinger.com') }}"></label>
            <label>Mail SMTP password <input type="password" name="mail_password"></label>
        </div>
        <div class="installer-actions">
            <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 5]) }}">← Back</a>
            <button class="btn btn-red" type="submit">Continue →</button>
        </div>
    </form>
@endsection
