@extends('install.layout')
@section('title', 'Step 5 — Payment Gateways')
@section('content')
    <h1 class="installer-h1">Step 5 · Payment Gateways</h1>
    <p class="installer-p">Paste keys for the gateways you'll use — each is optional and toggleable in admin later. Secrets are encrypted at rest.</p>
    <form class="installer-form" method="POST" action="{{ route('install.store', ['step' => 5]) }}">
        @csrf
        <label>Stripe secret key <input name="stripe_secret" value="{{ old('stripe_secret') }}" placeholder="sk_live_… / sk_test_…"></label>
        <label>PayPal client secret <input type="password" name="paypal_secret"></label>
        <div class="grid-2">
            <label>M-Pesa consumer key <input name="mpesa_consumer_key" value="{{ old('mpesa_consumer_key') }}"></label>
            <label>M-Pesa passkey <input type="password" name="mpesa_passkey"></label>
        </div>
        <div class="grid-2">
            <label>Pesapal consumer secret <input type="password" name="pesapal_consumer_secret"></label>
            <label>Paystack secret key <input type="password" name="paystack_secret_key"></label>
        </div>
        <label>SnapCashPay secret <input type="password" name="snapcashpay_secret"></label>
        <div class="installer-actions">
            <a class="btn btn-outline-red" href="{{ route('install.step', ['step' => 4]) }}">← Back</a>
            <button class="btn btn-red" type="submit">Continue →</button>
        </div>
    </form>
@endsection
