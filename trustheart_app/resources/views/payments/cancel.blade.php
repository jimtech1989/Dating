@extends('layouts.app')
@section('title', 'Payment Cancelled — LoveConnect')
@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title">Payment Cancelled</h1>
        <p class="auth-sub">No problem — you can pick up any time. Your card was not charged.</p>
        <a class="btn btn-red btn-block" href="{{ route('packages') }}">Back to Packages</a>
    </div>
</div>
@endsection
