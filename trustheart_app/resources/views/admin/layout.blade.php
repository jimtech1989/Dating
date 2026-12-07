<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — LoveConnect Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .admin-shell { display: grid; grid-template-columns: 230px 1fr; min-height: 100vh; }
        .admin-side { background: #22293A; color: #fff; padding: 22px 16px; }
        .admin-side a { display: block; color: rgba(255,255,255,.85); text-decoration: none; padding: 10px 12px; border-radius: 9px; font-size: 13.5px; }
        .admin-side a:hover, .admin-side a.active { background: #E4293F; color: #fff; }
        .admin-main { padding: 28px 32px; background: #F8FAFC; }
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 18px 0; }
        .kpi { background: #fff; border-radius: 12px; padding: 18px; box-shadow: 0 6px 18px rgba(34,41,58,.07); }
        .kpi small { color: #6B7280; font-size: 12px; }
        .kpi strong { display: block; font-size: 24px; color: #22293A; margin-top: 4px; }
        table.admin-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden; }
        .admin-table th, .admin-table td { padding: 11px 14px; border-bottom: 1px solid #EEF1F5; font-size: 13px; text-align: left; }
        .admin-table th { background: #FBE3E7; color: #22293A; }
    </style>
</head>
<body>
<div class="admin-shell">
    <nav class="admin-side">
        <p style="font-family:'Playfair Display',serif; font-size:20px; font-weight:800; margin:4px 12px 18px;">💕 LoveConnect</p>
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.users') }}">👥 Users</a>
        <a href="{{ route('admin.verification.queue') }}">✅ Verification Queue</a>
        <a href="{{ route('admin.fraud') }}">🚨 Fraud Console</a>
        <a href="{{ route('admin.payments') }}">💳 Payments</a>
        <a href="{{ route('admin.reports') }}">📈 Reconciliation</a>
        <a href="{{ route('home') }}">← Back to site</a>
    </nav>
    <main class="admin-main">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
