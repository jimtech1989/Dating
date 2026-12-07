{{-- SEO head partial (F-SEO2-002…019, F-SEO6): canonical, hreflang, OG, Twitter.
     Include with @include('partials.seo-meta', ['title' => ..., 'description' => ..., 'image' => ..., 'type' => 'website']) --}}
@php
    $seoTitle = $title ?? config('trustheart.brand.name', 'LoveConnect').' — '.config('trustheart.brand.tagline', 'Find Love. Build Together.');
    $seoDescription = $description ?? "LoveConnect is Kenya's trusted dating platform for the African diaspora and locals. Verified real people only — live face-motion verification, no static selfies.";
    $seoImage = $image ?? asset('images/hero-couple.jpg');
    $seoType = $type ?? 'website';
    $seoUrl = $url ?? url()->current();
    $locale = app()->getLocale() ?? 'en';
    $altLocale = $locale === 'sw' ? 'en' : 'sw';
@endphp

<link rel="canonical" href="{{ $seoUrl }}">
<link rel="alternate" hreflang="en" href="{{ $seoUrl }}">
<link rel="alternate" hreflang="sw" href="{{ $seoUrl }}">
<link rel="alternate" hreflang="x-default" href="{{ $seoUrl }}">

<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:locale" content="{{ $locale === 'sw' ? 'sw_KE' : 'en_US' }}">
<meta property="og:locale:alternate" content="{{ $altLocale === 'sw' ? 'sw_KE' : 'en_US' }}">
<meta property="og:site_name" content="{{ config('trustheart.brand.name', 'LoveConnect') }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
