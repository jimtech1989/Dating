<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Installer') — LoveConnect Setup</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .installer-wrap { min-height: 100vh; background: linear-gradient(160deg, #FFF1F3, #FBE3E7); display: flex; align-items: center; justify-content: center; padding: 30px 16px; }
        .installer-card { background: #fff; border-radius: 18px; box-shadow: 0 18px 50px rgba(34,41,58,.14); width: min(760px, 100%); padding: 36px 40px; }
        .installer-steps { display: flex; gap: 6px; margin: 18px 0 26px; flex-wrap: wrap; }
        .installer-step { flex: 1; min-width: 70px; height: 7px; border-radius: 99px; background: #F1D4D9; }
        .installer-step-done { background: #E4293F; }
        .installer-h1 { font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 800; color: #22293A; }
        .installer-p { color: #6B7280; font-size: 14px; margin: 8px 0 18px; line-height: 1.7; }
        .installer-form { display: grid; gap: 12px; }
        .installer-form label { font-size: 13px; font-weight: 600; color: #22293A; display: grid; gap: 5px; }
        .installer-form input, .installer-form select { padding: 11px 14px; border: 1.5px solid #E5E7EB; border-radius: 10px; font-size: 14px; font-family: 'Poppins', sans-serif; }
        .installer-form input:focus, .installer-form select:focus { outline: none; border-color: #E4293F; }
        .check-row { display: flex; justify-content: space-between; align-items: center; padding: 9px 12px; border: 1.5px solid #F1D4D9; border-radius: 10px; font-size: 13.5px; }
        .check-ok { color: #16A34A; font-weight: 700; }
        .check-bad { color: #DC2626; font-weight: 700; }
        .installer-actions { display: flex; justify-content: space-between; margin-top: 22px; gap: 12px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    </style>
</head>
<body>
<div class="installer-wrap">
    <div class="installer-card">
        <div class="brand" style="margin-bottom:6px;">
            <span class="brand-name" style="color:#E4293F;">LoveConnect</span>
            <span class="brand-tagline">TrustHeart Installer Wizard</span>
        </div>
        <div class="installer-steps" aria-label="Installer progress">
            @for ($i = 1; $i <= 8; $i++)
                <div class="installer-step {{ ($step ?? 0) >= $i ? 'installer-step-done' : '' }}"></div>
            @endfor
        </div>
        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </div>
</div>
</body>
</html>
