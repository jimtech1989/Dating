@extends('layouts.app')
@section('title', 'Dating Advice & Blog — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0; max-width:960px;">
    <h2 class="blog-heading">📌 Dating Advice &amp; Blog</h2>
    <div class="blog-grid">
        <article class="blog-card">
            <img src="{{ asset('images/blog-online-date.jpg') }}" alt="10 Tips for a Successful Online Date">
            <h3>10 Tips for a Successful Online Date</h3>
            <p class="blog-date">📅 Dec 1, 2026</p>
            <a class="link-red-bold" href="#">Read More →</a>
        </article>
        <article class="blog-card">
            <img src="{{ asset('images/blog-true-love.jpg') }}" alt="Signs You've Found True Love">
            <h3>Signs You've Found True Love</h3>
            <p class="blog-date">📅 Nov 25, 2026</p>
            <a class="link-red-bold" href="#">Read More →</a>
        </article>
    </div>
</div>
@endsection
