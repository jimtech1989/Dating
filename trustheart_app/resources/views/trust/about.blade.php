@extends('layouts.app')
@section('title', 'About Us — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0; max-width:860px;">
    <h1 class="section-title">About LoveConnect</h1>
    <div class="about-card" style="margin-top:26px;">
        <p>We are Kenya's trusted dating platform, built for the global African diaspora and locals at home.
        Our core promise: <strong>verified real people only</strong> — every profile with a ✓ has passed live
        face motion verification, and no static selfie uploads are accepted anywhere on the platform.</p>
        <p>Whether you are in Nairobi, London, Toronto or Dubai, LoveConnect helps you connect with
        like-minded people for love, friendship or marriage — safely.</p>
        <a class="btn btn-red" href="{{ route('register') }}">Join Free →</a>
    </div>
</div>
@endsection
