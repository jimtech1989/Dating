@extends('layouts.app')
@section('title', 'Your Matches — LoveConnect')
@section('content')
<div class="container-wide" style="padding:40px 0;">
    <div class="section-heading-row"><h2 class="section-title">Your Matches 💞</h2></div>
    <div class="members-grid">
        @forelse ($matches as $like)
            <article class="member-card">
                <div class="member-photo"><img src="{{ asset('images/member-brian.jpg') }}" alt="{{ $like->liked->name }}" loading="lazy"></div>
                <h3 class="member-name">{{ $like->liked->name }}</h3>
                <a class="btn btn-red btn-sm btn-block" href="{{ route('chat.start', $like->liked) }}">Message</a>
            </article>
        @empty
            <p class="section-sub">No matches yet — keep discovering!</p>
        @endforelse
    </div>
</div>
@endsection
