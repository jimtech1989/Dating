@extends('install.layout')
@section('title', 'Installation Complete')
@section('content')
    <h1 class="installer-h1">🎉 Installation Complete!</h1>
    <p class="installer-p">
        LoveConnect is installed and the installer is now locked. Add these cron jobs in cPanel
        (Cron Jobs → add, using your cPanel username):
    </p>
    <div class="installer-form">
        @foreach ($cron as $line)
            <div class="check-row"><code style="font-size:12px;">{{ $line }}</code></div>
        @endforeach
    </div>
    <p class="installer-p">
        For real-time chat, also run the queue worker (<code>php artisan queue:work</code>) and the
        Reverb websocket server if your host allows long-running processes. Full guide: docs/DEPLOYMENT_CPANEL.md.
    </p>
    <div class="installer-actions">
        <span></span>
        <a class="btn btn-red" href="/">Go to LoveConnect →</a>
    </div>
@endsection
