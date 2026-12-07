@extends('layouts.app')
@section('title', 'Chat Packages & Premium — LoveConnect')
@section('content')
<div class="container-wide" style="padding:46px 0;">
    <div class="section-heading-row">
        <h2 class="section-title">Chat Packages &amp; Premium</h2>
    </div>
    <p class="section-sub">Prices shown in {{ $currency }} · charged as {{ $currency }} · base prices set in KES</p>

    <div class="members-grid" style="grid-template-columns: repeat(4, 1fr);">
        @foreach ($packages as $package)
            <article class="member-card" style="padding:22px 18px; text-align:left;">
                <h3 class="member-name" style="font-size:17px;">{{ $package->name }}</h3>
                <p style="font-family:'Playfair Display',serif; font-size:28px; font-weight:800; color:#E4293F;">
                    {{ $package->display_currency }} {{ number_format($package->display_price, $package->display_currency === 'KES' ? 0 : 2) }}
                </p>
                <p class="member-city" style="justify-content:flex-start;">{{ $package->description }}</p>
                <ul class="why-list" style="margin:12px 0;">
                    @foreach ((array) $package->features as $feature)
                        <li><span class="why-check">✓</span> {{ $feature }}</li>
                    @endforeach
                </ul>
                <form method="POST" action="{{ route('packages.checkout', $package) }}">
                    @csrf
                    <button class="btn btn-red btn-block" type="submit">Buy Now</button>
                </form>
            </article>
        @endforeach
    </div>
</div>
@endsection
