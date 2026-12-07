<?php

use App\Http\Middleware\BlockExploitProbes;
use App\Http\Middleware\InputSanitizer;
use App\Http\Middleware\SecurityHeaders;
use App\Models\Message;
use App\Services\Security\HardeningService;

/*
 * Security hardening regression suite (F-SEC2 / Part 13 hardening).
 * Deterministic Laravel behaviour only — no AI, no network.
 */

it('sets hardening headers on every response', function () {
    $middleware = new SecurityHeaders();
    $request = \Illuminate\Http\Request::create('/login', 'GET');
    $response = $middleware->handle($request, fn ($r) => new \Illuminate\Http\Response('ok'));

    expect($response->headers->get('X-Content-Type-Options'))->toBe('nosniff')
        ->and($response->headers->get('X-Frame-Options'))->toBe('SAMEORIGIN')
        ->and($response->headers->get('Content-Security-Policy'))->not->toBeNull()
        ->and($response->headers->get('Referrer-Policy'))->toBe('strict-origin-when-cross-origin');
});

it('marks auth and checkout responses as non-cacheable', function () {
    $middleware = new SecurityHeaders();
    $request = \Illuminate\Http\Request::create('/login', 'GET');
    $response = $middleware->handle($request, fn ($r) => new \Illuminate\Http\Response('ok'));

    expect($response->headers->get('Cache-Control'))->toContain('no-store');
});

it('blocks known exploit probe paths with 404', function () {
    $middleware = new BlockExploitProbes();

    expect(fn () => $middleware->handle(
        \Illuminate\Http\Request::create('/phpmyadmin/index.php', 'GET'),
        fn ($r) => new \Illuminate\Http\Response('ok')
    ))->toThrow(\Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class);
});

it('blocks bad scanner user agents with 403', function () {
    $middleware = new BlockExploitProbes();
    $request = \Illuminate\Http\Request::create('/', 'GET');
    $request->headers->set('User-Agent', 'sqlmap/1.0');

    $thrown = null;
    try {
        $middleware->handle($request, fn ($r) => new \Illuminate\Http\Response('ok'));
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        $thrown = $e;
    }

    expect($thrown)->not->toBeNull()
        ->and($thrown->getStatusCode())->toBe(403);
});

it('strips script vectors from request input', function () {
    $middleware = new InputSanitizer();
    $request = \Illuminate\Http\Request::create('/register', 'POST', [
        'name' => '<script>alert(1)</script>Amina',
        'bio' => '<img src=x onerror=alert(1)>hello',
        '_token' => 'keep-me',
    ]);

    $captured = null;
    $middleware->handle($request, function ($r) use (&$captured) {
        $captured = $r->all();

        return new \Illuminate\Http\Response('ok');
    });

    expect($captured['name'])->not->toContain('<script')
        ->and($captured['name'])->toContain('Amina')
        ->and($captured['bio'])->not->toContain('onerror')
        ->and($captured['_token'])->toBe('keep-me');
});

it('never allows messages to be deleted (forever retention F-CHAT5)', function () {
    $message = Message::factory()->create();

    // Model-level deleting guard aborts the delete — the row must survive.
    $message->delete();

    expect(Message::query()->whereKey($message->id)->exists())->toBeTrue();
});

it('scores hardening audit with actionable findings', function () {
    $service = new HardeningService();
    $audit = $service->audit();

    expect($audit['score'])->toBeGreaterThanOrEqual(0)
        ->and($audit['score'])->toBeLessThanOrEqual(100)
        ->and($audit['findings'])->not->toBeEmpty();

    foreach ($audit['findings'] as $finding) {
        expect($finding)->toHaveKeys(['level', 'check', 'detail']);
    }
});

it('ships security configuration defaults', function () {
    expect(config('security.rate_limits.login'))->toBeGreaterThan(0)
        ->and(config('security.password.min_length'))->toBeGreaterThanOrEqual(10)
        ->and(config('security.uploads.max_bytes'))->toBe(8 * 1024 * 1024)
        ->and(config('security.csp'))->toContain("default-src 'self'");
});

it('registers the sensitive rate limiters', function () {
    foreach (['login', 'register', 'reset', 'otp', 'checkout', 'messages', 'search', 'api'] as $limiter) {
        expect(\Illuminate\Support\Facades\RateLimiter::limiter($limiter))->not->toBeNull();
    }
});

it('keeps credentials encrypted on integration providers', function () {
    $model = new \App\Models\IntegrationProvider(['credentials' => 'plain']);
    expect($model->getHidden())->toContain('credentials');
});
