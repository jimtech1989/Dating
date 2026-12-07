<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>429 — {{ config('trustheart.brand.name', 'LoveConnect') }}</title>
    <style>
        body { margin: 0; font-family: 'Poppins', system-ui, sans-serif; background: linear-gradient(160deg,#FFF1F3 0%,#FBE3E7 55%,#fff 100%); color: #22293A; min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; }
        .wrap { max-width: 560px; padding: 2.5rem 1.5rem; }
        h1 { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(3rem, 10vw, 5rem); margin: 0 0 .5rem; color: #B3122B; }
        h2 { font-family: 'Playfair Display', Georgia, serif; font-size: 1.6rem; margin: 0 0 1rem; }
        p { line-height: 1.7; color: #555b6b; margin: 0 0 1.75rem; }
        a.btn { display: inline-block; background: #E4293F; color: #fff; text-decoration: none; padding: .95rem 2.25rem; border-radius: 999px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>429</h1>
        <h2>{{ __('Slow down, love is not a race') }}</h2>
        <p>{{ __('You have made too many requests in a short time. Please wait a moment and try again. This limit keeps the community safe from abuse.') }}</p>
        <a class="btn" href="{{ url('/') }}">{{ __('Back to Home') }}</a>
    </div>
</body>
</html>
