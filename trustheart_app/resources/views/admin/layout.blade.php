<!doctype html>
<html lang="en" data-theme="{{ $lcTheme ?? 'love' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Console') — {{ config('app.name', 'AMOUR.COM') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ @filemtime(public_path('css/app.css')) ?: '20261207' }}">
</head>
<body class="admin-body">
<aside class="admin-sidebar">
    <div class="admin-brand">AMOUR<span>.COM</span></div>

    <nav class="admin-nav">
        {{-- Core operations --}}
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>{{ __('Dashboard') }}</a>
        <a href="{{ route('admin.users') }}" @class(['active' => request()->routeIs('admin.users*')])>{{ __('Users') }}</a>
        <a href="{{ route('admin.verification.queue') }}" @class(['active' => request()->routeIs('admin.verification*')])>{{ __('Verification Queue') }}</a>
        <a href="{{ route('admin.fraud') }}" @class(['active' => request()->routeIs('admin.fraud*')])>{{ __('Fraud & Safety') }}</a>

        {{-- Commerce --}}
        <a href="{{ route('admin.payments') }}" @class(['active' => request()->routeIs('admin.payments*')])>{{ __('Payments') }}</a>
        <a href="{{ route('admin.reports') }}" @class(['active' => request()->routeIs('admin.reports')])>{{ __('Reconciliation') }}</a>

        {{-- Multi-tenancy --}}
        <a href="{{ route('admin.tenants') }}" @class(['active' => request()->routeIs('admin.tenants*')])>{{ __('Tenants') }}</a>

        {{-- Engagement engine --}}
        <a href="{{ route('admin.triggers') }}" @class(['active' => request()->routeIs('admin.triggers*')])>{{ __('Triggers') }}</a>

        {{-- F-WC family consoles --}}
        <a href="{{ route('admin.support') }}" @class(['active' => request()->routeIs('admin.support*')])>{{ __('Support Desk') }}</a>
        <a href="{{ route('admin.moderation') }}" @class(['active' => request()->routeIs('admin.moderation*')])>{{ __('Moderation Queue') }}</a>
        <a href="{{ route('admin.wallets') }}" @class(['active' => request()->routeIs('admin.wallets*')])>{{ __('Wallet Ops') }}</a>
        <a href="{{ route('admin.referrals') }}" @class(['active' => request()->routeIs('admin.referrals*')])>{{ __('Referrals') }}</a>
        <a href="{{ route('admin.events') }}" @class(['active' => request()->routeIs('admin.events*')])>{{ __('Events') }}</a>
        <a href="{{ route('admin.gifts') }}" @class(['active' => request()->routeIs('admin.gifts*')])>{{ __('Gift Catalogue') }}</a>
        <a href="{{ route('admin.loyalty') }}" @class(['active' => request()->routeIs('admin.loyalty*')])>{{ __('Loyalty & Rewards') }}</a>

        {{-- Content & SEO --}}
        <a href="{{ route('admin.seo') }}" @class(['active' => request()->routeIs('admin.seo*')])>{{ __('SEO') }}</a>
        <a href="{{ route('admin.media') }}" @class(['active' => request()->routeIs('admin.media*')])>{{ __('Media Library') }}</a>

        {{-- Analytics --}}
        <a href="{{ route('admin.charts') }}" @class(['active' => request()->routeIs('admin.charts*')])>{{ __('Charts & Reports') }}</a>

        {{-- Security --}}
        <a href="{{ route('admin.hardening') }}" @class(['active' => request()->routeIs('admin.hardening*')])>{{ __('Security Hardening') }}</a>

        {{-- Settings mega-menu (§154 — 60+ config surfaces, one hub) --}}
        <details class="admin-mega" @open(request()->routeIs('admin.settings*') ? 'open' : null)>
            <summary @class(['active' => request()->routeIs('admin.settings*')])>{{ __('Settings') }}</summary>
            <div class="admin-mega-grid">
                <a href="{{ route('admin.settings', ['group' => 'general']) }}">{{ __('General & Branding') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'smtp']) }}">{{ __('Email & SMTP') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'payments']) }}">{{ __('Payments & Gateways') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'security']) }}">{{ __('Security') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'spam']) }}">{{ __('Anti-Spam') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'profiles']) }}">{{ __('Profile & Photos') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'messaging']) }}">{{ __('Messaging') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'notifications']) }}">{{ __('Notifications') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'currency']) }}">{{ __('Currency & Payments') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'packages']) }}">{{ __('Packages') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'coupons']) }}">{{ __('Coupons & Offers') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'membership']) }}">{{ __('Membership Rules') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'seo']) }}">{{ __('SEO Settings') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'social']) }}">{{ __('Social Media') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'appearance']) }}">{{ __('Theme & Appearance') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'menus']) }}">{{ __('Menus & Navigation') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'cms']) }}">{{ __('CMS Pages') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'languages']) }}">{{ __('Languages') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'cache']) }}">{{ __('Cache & Maintenance') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'whatsapp']) }}">{{ __('WhatsApp API') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'backup']) }}">{{ __('Backups') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'legal']) }}">{{ __('Legal') }}</a>
                <a href="{{ route('admin.settings', ['group' => 'logs']) }}">{{ __('Logs & Audit') }}</a>
            </div>
        </details>
    </nav>
</aside>

<main class="admin-main">
    <header class="admin-topbar">
        <button type="button" class="admin-nav-toggle" onclick="document.body.classList.toggle('admin-nav-open')" aria-label="Toggle navigation">☰ {{ __('Menu') }}</button>
        <div>
            <h1>@yield('title', 'Admin Console')</h1>
            <p class="admin-subtitle">@yield('subtitle', 'Platform operations')</p>
        </div>
        <div class="admin-actions">
            <span class="admin-badge">{{ auth()->user()?->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="admin-logout">{{ __('Logout') }}</button>
            </form>
        </div>
    </header>

    @if (session('status'))
        <div class="admin-alert">{{ session('status') }}</div>
    @endif

    <section class="admin-content">
        @yield('content')
    </section>

    <footer class="admin-footer">© {{ date('Y') }} AMOUR.COM</footer>
</main>
<button type="button" class="admin-nav-backdrop" aria-label="Close navigation" onclick="document.body.classList.remove('admin-nav-open')"></button>
</body>
</html>
