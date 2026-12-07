@extends('layouts.app')
@section('title', 'Success Stories — LoveConnect')
@section('content')
<div class="container-wide" style="padding:50px 0;">
    <div class="section-heading-row">
        <svg class="heading-heart" width="28" height="26" viewBox="0 0 32 30"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
        <h2 class="section-title">Our Success Stories</h2>
        <svg class="heading-heart" width="28" height="26" viewBox="0 0 32 30"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
    </div>
    <div class="story-grid" style="margin-top:30px;">
        <a href="#" class="story-card"><img src="{{ asset('images/story-soulmates.jpg') }}" alt="From strangers to soulmates"><span class="story-caption">From strangers<br>to soulmates ❤</span></a>
        <a href="#" class="story-card"><img src="{{ asset('images/story-wedding.jpg') }}" alt="A wedding born online"><span class="story-caption">A wedding<br>born online ❤</span></a>
        <a href="#" class="story-card"><img src="{{ asset('images/story-distance.jpg') }}" alt="True love knows no distance"><span class="story-caption">True love<br>knows no distance ❤</span></a>
    </div>
</div>
@endsection
