<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $lcTheme ?? 'love' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LoveConnect — Find Love. Build Together.')</title>
    <meta name="description" content="@yield('meta_description', 'LoveConnect is Kenya\'s trusted dating platform for the African diaspora and locals. Verified real people only — live face-motion verification, no static selfies.')">
    <meta property="og:title" content="@yield('og_title', 'LoveConnect — Find Love. Build Together.')">
    <meta property="og:description" content="Connect with amazing people, build lasting relationships and find happiness together.">
    <meta property="og:image" content="{{ asset('images/hero-couple.jpg') }}">
    {{-- F-SEO2-002…015: canonical, hreflang, complete OG + Twitter cards --}}
    @include('partials.seo-meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,700;0,800;1,600;1,700&family=Dancing+Script:wght@500;600;700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: '20261207' }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    {{-- F-PWA: manifest, theme colour, iOS icon --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#E4293F">
    <link rel="apple-touch-icon" href="{{ asset('images/app-icon.png') }}">
</head>
<body class="bg-white text-love-ink font-sans antialiased">

{{-- ===================== Top navigation ===================== --}}
<header class="site-header">
    <div class="container-nav">
        <a href="{{ route('home') }}" class="brand" aria-label="LoveConnect home">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 30" width="38" height="36"><path fill="#E4293F" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/><path fill="#fff" d="M11.2 7.4c-2 0-3.7 1.5-3.7 3.7 0 3.4 4.6 6.6 8.5 9-3.5-2.9-7-6.4-7-9.9 0-1.6 1-2.8 2.2-2.8 1 0 1.8.6 2.2 1.5-.6-1.5-1.3-1.5-2.2-1.5z" opacity=".55"/></svg>
            </span>
            <span class="brand-text">
                <span class="brand-name">LoveConnect</span>
                <span class="brand-tagline">Find Love. Build Together.</span>
            </span>
        </a>

        <nav class="main-nav" aria-label="Main">
            <a href="{{ route('home') }}" class="nav-link nav-link-active">Home</a>
            <a href="{{ route('about') }}" class="nav-link">About Us <span class="caret">⌄</span></a>
            <a href="{{ route('discover') }}" class="nav-link">Members <span class="caret">⌄</span></a>
            <a href="{{ route('stories') }}" class="nav-link">Success Stories</a>
            <a href="{{ route('blog') }}" class="nav-link">Blog</a>
            <a href="{{ route('contact') }}" class="nav-link">Contact Us</a>
        </nav>

        <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false"
                onclick="var n=this.previousElementSibling;var open=n.classList.toggle('open');this.setAttribute('aria-expanded',open?'true':'false');">
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
            <span class="nav-toggle-bar"></span>
        </button>

        <div class="header-actions">
            <button class="header-search" type="button" aria-label="Search" onclick="window.location='{{ route('discover') }}'">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            </button>
            @auth
                <a href="{{ route('discover') }}" class="btn btn-outline-red btn-sm">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="inline-block">@csrf
                    <button class="btn btn-red btn-sm" type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-red btn-sm">
                    Login
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/></svg>
                </a>
                <a href="{{ route('register') }}" class="btn btn-red btn-sm">
                    Register
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="10" cy="8" r="4"/><path d="M2 21c0-4 3.6-6 8-6 1.2 0 2.3.1 3.3.4M19 14v6M16 17h6"/></svg>
                </a>
            @endauth
        </div>
    </div>
</header>

<main>
@yield('content')
</main>

@unless (request()->routeIs('home'))
{{-- ===================== Newsletter strip ===================== --}}
<section class="newsletter-strip">
    <div class="container-wide newsletter-inner">
        <div class="newsletter-left">
            <div class="newsletter-icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="m2 7 10 6L22 7"/></svg>
            </div>
            <div>
                <h3 class="newsletter-title">Subscribe to Our Newsletter</h3>
                <p class="newsletter-sub">Get the latest dating tips, success stories and special offers.</p>
            </div>
        </div>
        <form class="newsletter-form" method="POST" action="{{ route('newsletter') }}">
            @csrf
            <input type="email" name="email" required placeholder="Enter your email address" class="newsletter-input" aria-label="Email address">
            <button type="submit" class="btn btn-red">Subscribe</button>
        </form>
        <div class="newsletter-script">
            Stay connected<br>with LoveConnect!
            <svg class="newsletter-heart" width="26" height="24" viewBox="0 0 32 30"><path fill="none" stroke="#E4293F" stroke-width="2" d="M16 27S3 19 3 11a6.4 6.4 0 0 1 13-2.5A6.4 6.4 0 0 1 29 11c0 8-13 16-13 16z"/></svg>
        </div>
    </div>
</section>
@endunless

{{-- ===================== Footer ===================== --}}
<footer class="site-footer">
    <div class="footer-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 70" preserveAspectRatio="none">
            <rect width="1440" height="70" fill="#E4293F"></rect>
            <path fill="none" stroke="#ffffff" stroke-width="3" d="M0,34 C240,64 480,4 720,24 C960,44 1200,54 1440,14"></path>
            <path fill="none" stroke="#ffffff" stroke-width="2" opacity="0.7" d="M0,50 C240,80 480,20 720,40 C960,60 1200,70 1440,30"></path>
            <path fill="#22293A" d="M0,58 C240,70 480,50 720,55 C960,60 1200,64 1440,50 L1440,70 L0,70 Z"></path>
        </svg>
    </div>
    <div class="container-wide footer-grid">
        <div class="footer-col footer-brand-col">
            <a href="{{ route('home') }}" class="brand brand-footer">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 30" width="36" height="34"><path fill="#ffffff" d="M16 29S1.5 19.9 1.5 10.6C1.5 5.3 5.6 1.5 10.4 1.5c2.7 0 5 1.3 6.6 3.4h-1.2c1.6-2.1 3.9-3.4 6.6-3.4 4.8 0 8.9 3.8 8.9 9.1C31.3 19.9 16 29 16 29z"/></svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">LoveConnect</span>
                    <span class="brand-tagline">Find Love. Build Together.</span>
                </span>
            </a>
            <div class="footer-socials" aria-label="Social media">
                <a href="#" class="social-btn" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.27-.12-2.42-.12-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.73v8z"/></svg></a>
                <a href="#" class="social-btn" aria-label="X"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 3h3.2l-7 8 8.2 10h-6.4l-5-6.1L4.7 21H1.5l7.5-8.6L1.2 3h6.6l4.5 5.6zm-1.1 16h1.8L7.7 4.8H5.8z"/></svg></a>
                <a href="#" class="social-btn" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1.2" fill="currentColor" stroke="none"/></svg></a>
                <a href="#" class="social-btn" aria-label="YouTube"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M23 7.5s-.2-1.6-.9-2.3c-.9-.9-1.8-.9-2.3-1C16.6 4 12 4 12 4s-4.6 0-7.8.2c-.5.1-1.5.1-2.3 1-.7.7-.9 2.3-.9 2.3S.8 9.4.8 11.3v1.4c0 1.9.2 3.8.2 3.8s.2 1.6.9 2.3c.9.9 2 .9 2.5 1 1.8.2 7.6.2 7.6.2s4.6 0 7.8-.2c.5-.1 1.5-.1 2.3-1 .7-.7.9-2.3.9-2.3s.2-1.9.2-3.8v-1.4c0-1.9-.2-3.8-.2-3.8zM9.8 15.1V8.9l6 3.1z"/></svg></a>
                <a href="#" class="social-btn" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.5 8.5H3.4V21h3.1zM4.9 3.2A1.8 1.8 0 1 0 5 6.8a1.8 1.8 0 0 0 0-3.6zM21 13.9c0-3.4-1.8-5.6-4.6-5.6-1.7 0-2.7.9-3.2 1.8h-.1V8.5H10V21h3.1v-6.2c0-1.6.6-2.8 2.1-2.8 1.4 0 2 .9 2 2.8V21H21z"/></svg></a>
            </div>
        </div>

        <div class="footer-col">
            <h4 class="footer-heading">Quick Links</h4>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('discover') }}">Members</a></li>
                <li><a href="{{ route('stories') }}">Success Stories</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4 class="footer-heading">Support</h4>
            <ul class="footer-links">
                <li><a href="{{ route('contact') }}">FAQs</a></li>
                <li><a href="{{ route('trust.safety') }}">Safety Tips</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4 class="footer-heading">Stay Connected</h4>
            <p class="footer-sub">Join our community for love and more.</p>
            <form class="footer-form" method="POST" action="{{ route('newsletter') }}">
                @csrf
                <input type="email" name="email" required placeholder="Your email address" class="footer-input" aria-label="Email address">
                <button type="submit" class="btn btn-red">Subscribe</button>
            </form>
            <div class="footer-follow">
                <p class="footer-follow-title">Follow Us:</p>
                <div class="footer-socials" aria-label="Follow LoveConnect">
                    <a href="#" class="social-btn" aria-label="Facebook"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V7.9c0-.9.25-1.5 1.55-1.5h1.65V3.6c-.3-.04-1.27-.12-2.42-.12-2.4 0-4.05 1.47-4.05 4.17V9.9H7.5V13h2.73v8z"/></svg></a>
                    <a href="#" class="social-btn" aria-label="X"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 3h3.2l-7 8 8.2 10h-6.4l-5-6.1L4.7 21H1.5l7.5-8.6L1.2 3h6.6l4.5 5.6zm-1.1 16h1.8L7.7 4.8H5.8z"/></svg></a>
                    <a href="#" class="social-btn" aria-label="Instagram"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1.2" fill="currentColor" stroke="none"/></svg></a>
                    <a href="#" class="social-btn" aria-label="YouTube"><svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"><path d="M23 7.5s-.2-1.6-.9-2.3c-.9-.9-1.8-.9-2.3-1C16.6 4 12 4 12 4s-4.6 0-7.8.2c-.5.1-1.5.1-2.3 1-.7.7-.9 2.3-.9 2.3S.8 9.4.8 11.3v1.4c0 1.9.2 3.8.2 3.8s.2 1.6.9 2.3c.9.9 2 .9 2.5 1 1.8.2 7.6.2 7.6.2s4.6 0 7.8-.2c.5-.1 1.5-.1 2.3-1 .7-.7.9-2.3.9-2.3s.2-1.9.2-3.8v-1.4c0-1.9-.2-3.8-.2-3.8zM9.8 15.1V8.9l6 3.1z"/></svg></a>
                    <a href="#" class="social-btn" aria-label="LinkedIn"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.5 8.5H3.4V21h3.1zM4.9 3.2A1.8 1.8 0 1 0 5 6.8a1.8 1.8 0 0 0 0-3.6zM21 13.9c0-3.4-1.8-5.6-4.6-5.6-1.7 0-2.7.9-3.2 1.8h-.1V8.5H10V21h3.1v-6.2c0-1.6.6-2.8 2.1-2.8 1.4 0 2 .9 2 2.8V21H21z"/></svg></a>
                </div>
            </div>
        </div>

        <div class="footer-col footer-neon-col footer-script-col">
            <div class="footer-neon" aria-hidden="true">
                <svg width="180" height="150" viewBox="0 0 180 150">
                    <path fill="none" stroke="#ffffff" stroke-width="3" d="M90 132S38 98 38 62a24 24 0 0 1 52-11 24 24 0 0 1 52 11c0 36-52 70-52 70z"/>
                    <path fill="none" stroke="#E4293F" stroke-width="3" d="M96 112S56 86 56 58a19 19 0 0 1 40-9 19 19 0 0 1 40 9c0 28-40 54-40 54z"/>
                    <path fill="none" stroke="#ffffff" stroke-width="2" opacity="0.7" d="M84 142S44 116 44 86a16 16 0 0 1 34-8 16 16 0 0 1 34 8c0 30-28 56-28 56z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container-wide footer-bottom-inner">
            <p>© 2026 LoveConnect. All Rights Reserved.</p>
            <p class="footer-bottom-links">
                <a href="{{ route('privacy') }}">Privacy Policy</a> |
                <a href="{{ route('terms') }}">Cookie Policy</a> |
                <a href="{{ route('contact') }}">Contact Us</a>
            </p>
        </div>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
<script src="{{ asset('js/pwa.js') }}" defer></script>
{{-- F-PWA2-005 / F-PWA5-017 / F-PWA-026 / F-PWA2-028: offline banner, install bar, update prompt --}}
<div id="lc-offline-banner" hidden style="position:fixed;left:0;right:0;bottom:0;z-index:60;background:#22293A;color:#fff;text-align:center;padding:.65rem 1rem;font-size:.9rem;">
    {{ __('You are offline — messages will send when you reconnect.') }}
</div>
<div id="lc-install-bar" hidden style="position:fixed;left:1rem;right:1rem;bottom:1rem;z-index:60;background:#fff;border:1px solid #FBE3E7;border-radius:16px;box-shadow:0 12px 30px rgba(34,41,58,.18);padding:1rem 1.25rem;display:flex;gap:.75rem;align-items:center;justify-content:space-between;">
    <span style="font-size:.9rem;color:#22293A;">{{ __('Install LoveConnect — faster, works offline, one tap away.') }}</span>
    <span style="display:flex;gap:.5rem;">
        <button data-lc-install type="button" style="background:#E4293F;color:#fff;border:0;border-radius:999px;padding:.55rem 1.15rem;font-weight:600;cursor:pointer;">{{ __('Install') }}</button>
        <button data-lc-install data-lc-install-dismiss type="button" style="background:transparent;color:#555b6b;border:0;padding:.55rem .75rem;cursor:pointer;">{{ __('Later') }}</button>
    </span>
</div>
<div id="lc-update-prompt" hidden style="position:fixed;left:1rem;right:1rem;top:1rem;z-index:60;background:#22293A;color:#fff;border-radius:12px;padding:.75rem 1rem;text-align:center;font-size:.9rem;cursor:pointer;" data-lc-update-apply>
    {{ __('A new version of LoveConnect is available — tap to update.') }}
</div>
</body>
</html>
