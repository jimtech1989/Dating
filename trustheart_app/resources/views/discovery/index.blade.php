@extends('layouts.app')
@section('title', 'Discover Members — LoveConnect')
@section('content')
<div class="container-wide" style="padding:40px 0;">
    <div class="section-heading-row">
        <h2 class="section-title">Discover</h2>
    </div>
    <p class="section-sub">Every profile with a ✓ has passed live face motion verification — no static selfies accepted.</p>

    <form method="GET" action="{{ route('discover') }}" class="search-widget-form" style="margin-bottom:26px;">
        <input type="number" name="age_min" placeholder="Age min" value="{{ request('age_min') }}" class="form-input form-input-plain">
        <input type="number" name="age_max" placeholder="Age max" value="{{ request('age_max') }}" class="form-input form-input-plain">
        <input type="text" name="country" placeholder="Country (e.g. KE)" value="{{ request('country') }}" class="form-input form-input-plain">
        <button class="btn btn-red" type="submit">Apply filters</button>
        <label class="remember-me"><input type="checkbox" name="verified_only" value="1" @checked(request('verified_only'))> Verified only</label>
        <label class="remember-me"><input type="checkbox" name="online_now" value="1" @checked(request('online_now'))> Online now</label>
    </form>

    <div class="members-grid">
        @forelse ($members as $member)
            <article class="member-card">
                <div class="member-photo"><img src="{{ asset('images/member-mary.jpg') }}" alt="{{ $member->name }}" loading="lazy"></div>
                <h3 class="member-name">{{ $member->name }}, {{ $member->age() ?? '—' }}</h3>
                <p class="member-city">📍 {{ $member->city }}</p>
                <div style="display:flex; gap:6px;">
                    <form method="POST" action="{{ route('like', $member) }}" style="flex:1;">@csrf
                        <button class="btn btn-red btn-sm btn-block" type="submit">❤ Like</button></form>
                    <a class="btn btn-outline-red btn-sm" style="flex:1;" href="{{ route('profile.show', $member) }}">View</a>
                </div>
            </article>
        @empty
            <p class="section-sub">No members match those filters yet — try widening your search.</p>
        @endforelse
    </div>
    <div style="margin-top:26px;">{{ $members->links() }}</div>
</div>
@endsection
