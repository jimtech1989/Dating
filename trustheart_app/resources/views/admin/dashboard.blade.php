@extends('admin.layout')
@section('title', 'Dashboard')
@section('subtitle', 'Platform operations overview')

@section('content')

<div class="blog-heading-row" style="margin-bottom:1rem;">
    <div class="admin-actions">
        @foreach ([7, 30, 90] as $d)
            <a class="btn {{ $days === $d ? 'btn-red' : 'btn-outline-red' }} btn-sm" href="{{ route('admin.dashboard', ['days' => $d]) }}">{{ $d }} days</a>
        @endforeach
    </div>
</div>

{{-- ============================ KPI GRID ============================ --}}
<div class="kpi-grid">
    <div class="kpi"><small>Revenue · last {{ $days }} days (KES)</small><strong>{{ number_format((float) $revenue, 0) }}</strong><small>Today: KES {{ number_format((float) $revenueToday, 0) }}</small></div>
    <div class="kpi"><small>Signups · last {{ $days }} days</small><strong>{{ $signups }}</strong><small>Today: {{ $signupsToday }}</small></div>
    <div class="kpi"><small>Total users</small><strong>{{ number_format($totalUsers) }}</strong></div>
    <div class="kpi"><small>Active today</small><strong>{{ number_format($activeToday) }}</strong></div>
    <div class="kpi"><small>Messages today</small><strong>{{ number_format($messagesToday) }}</strong></div>
    <div class="kpi"><small>Conversations</small><strong>{{ number_format($conversations) }}</strong></div>
    <div class="kpi"><small>Likes · last {{ $days }} days</small><strong>{{ number_format($likes) }}</strong></div>
    <div class="kpi"><small>Gifts sent · last {{ $days }} days</small><strong>{{ number_format($giftsSent) }}</strong></div>
    <div class="kpi"><small>Boosts · last {{ $days }} days</small><strong>{{ number_format($boosts) }}</strong></div>
    <div class="kpi"><small>Purchases · last {{ $days }} days</small><strong>{{ number_format($purchases) }}</strong></div>
    <div class="kpi"><small>Open reports</small><strong>{{ number_format($openReports) }}</strong></div>
    <div class="kpi"><small>Pending verification reviews</small><strong>{{ number_format($pendingReviews) }}</strong></div>
    <div class="kpi"><small>Fraud blocks · last {{ $days }} days</small><strong>{{ number_format($fraudBlocks) }}</strong></div>
    <div class="kpi"><small>Face verifications approved</small><strong>{{ number_format((int) ($verifications['approved'] ?? 0)) }}</strong></div>
    <div class="kpi"><small>Rejected verifications</small><strong>{{ number_format((int) ($verifications['rejected'] ?? 0)) }}</strong></div>
</div>

{{-- ============================ SPARKLINES ============================ --}}
<div class="admin-cols-2">
    <div class="admin-panel">
        <h2>Signups — last 14 days</h2>
        @php
            $maxS = max(1, max($signupsSeries));
            $ptsS = collect($signupsSeries)->values()->map(fn ($v, $i) => round($i * (120 / 13), 1).','.round(36 - ($v / $maxS) * 32, 1))->implode(' ');
        @endphp
        <svg class="admin-spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-label="Signups trend">
            <polyline fill="none" stroke="var(--love-red)" stroke-width="2.5" points="{{ $ptsS }}"/>
        </svg>
    </div>
    <div class="admin-panel">
        <h2>Revenue (KES) — last 14 days</h2>
        @php
            $maxR = max(1, max($revenueSeries));
            $ptsR = collect($revenueSeries)->values()->map(fn ($v, $i) => round($i * (120 / 13), 1).','.round(36 - ($v / $maxR) * 32, 1))->implode(' ');
        @endphp
        <svg class="admin-spark" viewBox="0 0 120 40" preserveAspectRatio="none" aria-label="Revenue trend">
            <polyline fill="none" stroke="var(--love-red-deep)" stroke-width="2.5" points="{{ $ptsR }}"/>
        </svg>
    </div>
</div>

{{-- ============================ RECENT ACTIVITY ============================ --}}
<div class="admin-cols-2" style="margin-top:1.15rem;">
    <div class="admin-panel">
        <h2>Latest signups</h2>
        <div class="admin-table-wrap" style="border:0;">
            <table class="admin-table">
                <thead><tr><th>User</th><th>Email</th><th>Joined</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($recentUsers as $u)
                    <tr>
                        <td><a class="link-red-bold" href="{{ route('admin.users.show', $u) }}">{{ $u->name }}</a></td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->created_at?->format('M j, Y') }}</td>
                        <td>{{ $u->is_banned ? 'Banned' : 'Active' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No users yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="admin-panel">
        <h2>Latest payments</h2>
        <div class="admin-table-wrap" style="border:0;">
            <table class="admin-table">
                <thead><tr><th>#</th><th>User</th><th>Amount (KES)</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                @forelse ($recentPayments as $t)
                    <tr>
                        <td>{{ $t->id }}</td>
                        <td>{{ $t->user_id }}</td>
                        <td>{{ number_format((float) $t->canonical_amount_kes, 0) }}</td>
                        <td>{{ $t->getRawOriginal('status') }}</td>
                        <td>{{ $t->created_at?->format('M j, g:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No payments yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ============================ FEATURE MODULES ============================ --}}
<h2 class="admin-section-title">Console features</h2>
<div class="admin-module-grid">
    <a class="admin-module" href="{{ route('admin.users') }}"><span class="admin-module-icon">👥</span><strong>Users</strong><small>Members, bans, profiles</small></a>
    <a class="admin-module" href="{{ route('admin.verification.queue') }}"><span class="admin-module-icon">✅</span><strong>Verification</strong><small>Face-verification reviews</small></a>
    <a class="admin-module" href="{{ route('admin.moderation') }}"><span class="admin-module-icon">🛡️</span><strong>Moderation</strong><small>Cases, claims, actions</small></a>
    <a class="admin-module" href="{{ route('admin.reports') }}"><span class="admin-module-icon">⚠️</span><strong>Reports</strong><small>Member reports &amp; abuse</small></a>
    <a class="admin-module" href="{{ route('admin.payments') }}"><span class="admin-module-icon">💳</span><strong>Payments</strong><small>Transactions &amp; refunds</small></a>
    <a class="admin-module" href="{{ route('admin.wallets') }}"><span class="admin-module-icon">👛</span><strong>Wallets</strong><small>Credits &amp; wallet ops</small></a>
    <a class="admin-module" href="{{ route('admin.gifts') }}"><span class="admin-module-icon">🎁</span><strong>Gifts</strong><small>Gift catalogue &amp; sends</small></a>
    <a class="admin-module" href="{{ route('admin.referrals') }}"><span class="admin-module-icon">🔗</span><strong>Referrals</strong><small>Referral programme</small></a>
    <a class="admin-module" href="{{ route('admin.loyalty') }}"><span class="admin-module-icon">⭐</span><strong>Loyalty</strong><small>Points &amp; tiers</small></a>
    <a class="admin-module" href="{{ route('admin.media') }}"><span class="admin-module-icon">🖼️</span><strong>Media</strong><small>Photos &amp; audits</small></a>
    <a class="admin-module" href="{{ route('admin.events') }}"><span class="admin-module-icon">📅</span><strong>Events</strong><small>Events &amp; RSVPs</small></a>
    <a class="admin-module" href="{{ route('admin.triggers') }}"><span class="admin-module-icon">⚡</span><strong>Triggers</strong><small>Automation rules</small></a>
    <a class="admin-module" href="{{ route('admin.charts') }}"><span class="admin-module-icon">📈</span><strong>Charts</strong><small>Analytics &amp; exports</small></a>
    <a class="admin-module" href="{{ route('admin.fraud') }}"><span class="admin-module-icon">🕵️</span><strong>Fraud</strong><small>Shadow-bans &amp; blocks</small></a>
    <a class="admin-module" href="{{ route('admin.hardening') }}"><span class="admin-module-icon">🔒</span><strong>Hardening</strong><small>Security posture</small></a>
    <a class="admin-module" href="{{ route('admin.seo') }}"><span class="admin-module-icon">🔍</span><strong>SEO</strong><small>Meta &amp; indexing</small></a>
    <a class="admin-module" href="{{ route('admin.support') }}"><span class="admin-module-icon">🎧</span><strong>Support</strong><small>Tickets &amp; replies</small></a>
    <a class="admin-module" href="{{ route('admin.tenants') }}"><span class="admin-module-icon">🏢</span><strong>Tenants</strong><small>White-label tenants</small></a>
    <a class="admin-module" href="{{ route('admin.settings') }}"><span class="admin-module-icon">⚙️</span><strong>Settings</strong><small>Platform configuration</small></a>
</div>

{{-- ============================ THEME SWITCHER ============================ --}}
<h2 class="admin-section-title">Theme &amp; appearance — 10 bright themes</h2>
<div class="admin-panel">
    @php
        $themeColors = [
            'love' => ['#E4293F', '#96081F'], 'ocean' => ['#0EA5E9', '#075985'],
            'emerald' => ['#10B981', '#065F46'], 'royal' => ['#8B5CF6', '#5B21B6'],
            'sunset' => ['#F97316', '#9A3412'], 'bubblegum' => ['#EC4899', '#9D174D'],
            'teal' => ['#14B8A6', '#115E59'], 'indigo' => ['#6366F1', '#3730A3'],
            'gold' => ['#F59E0B', '#92400E'], 'cyan' => ['#06B6D4', '#155E75'],
        ];
    @endphp
    <div class="theme-grid">
        @foreach (\App\Http\Controllers\Admin\ThemeController::THEMES as $slug => $label)
            <form method="POST" action="{{ route('admin.theme') }}">
                @csrf
                <input type="hidden" name="theme" value="{{ $slug }}">
                <button type="submit" class="theme-card {{ ($lcTheme ?? 'love') === $slug ? 'is-active' : '' }}" style="width:100%;">
                    <span class="theme-swatch" style="background:linear-gradient(135deg, {{ $themeColors[$slug][0] }}, {{ $themeColors[$slug][1] }});"></span>
                    <span>{{ $label }}</span>
                </button>
            </form>
        @endforeach
    </div>
</div>

@endsection
