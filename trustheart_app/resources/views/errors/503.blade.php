<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('trustheart.brand.name', 'LoveConnect') }} — {{ __('Maintenance') }}</title>
    <style>
        body { margin: 0; font-family: 'Poppins', system-ui, sans-serif; background: linear-gradient(160deg,#FFF1F3 0%,#FBE3E7 55%,#fff 100%); color: #22293A; min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; }
        .wrap { max-width: 560px; padding: 2.5rem 1.5rem; }
        h1 { font-family: 'Playfair Display', Georgia, serif; font-size: clamp(2.5rem, 9vw, 4.5rem); margin: 0 0 .5rem; color: #B3122B; }
        h2 { font-family: 'Playfair Display', Georgia, serif; font-size: 1.6rem; margin: 0 0 1rem; }
        p { line-height: 1.7; color: #555b6b; margin: 0 0 1.75rem; }
        a.btn { display: inline-block; background: #E4293F; color: #fff; text-decoration: none; padding: .95rem 2.25rem; border-radius: 999px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>{{ __('Be right back') }}</h1>
        <h2>{{ __('We are making things better for you') }}</h2>
        <p>{{ config('trustheart.brand.name', 'LoveConnect') }} {{ __('is undergoing scheduled maintenance. We will be back shortly — your matches and messages are waiting for you.') }}</p>
        <a class="btn" href="{{ url('/') }}">{{ __('Try again') }}</a>
    </div>
</body>
</html>
