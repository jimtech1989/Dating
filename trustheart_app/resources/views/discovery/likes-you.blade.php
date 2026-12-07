@extends('layouts.app')
@section('title', 'Who Likes You — LoveConnect')
@section('content')
<div class="container-wide" style="padding:40px 0;">
    <div class="section-heading-row"><h2 class="section-title">Who Likes You 💖</h2></div>
    <p class="section-sub">Premium members can see everyone who liked their profile.</p>
    <div class="members-grid">
        @forelse ($likes as $like)
            <article class="member-card">
                <div class="member-photo"><img src="{{ asset('images/member-faith.jpg') }}" alt="{{ $like->liker->name }}" loading="lazy"></div>
                <h3 class="member-name">{{ $like->liker->name }}</h3>
                <a class="btn btn-red btn-sm btn-block" href="{{ route('profile.show', $like->liker) }}">View Profile</a>
            </article>
        @empty
            <p class="section-sub">No likes yet — polish your profile to stand out!</p>
        @endforelse
    </div>
</div>
@endsection
