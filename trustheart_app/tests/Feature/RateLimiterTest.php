<?php

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Regression: the throttle callbacks must return Limit instances. A wrong
 * facade call (RateLimiter::perMinute instead of Limit::perMinute) only
 * explodes at request time inside throttle middleware — every login POST
 * 500ed in production while the whole test suite stayed green.
 */
it('registers working rate limiters for every throttled surface', function () {
    foreach (['login', 'register', 'reset', 'otp', 'checkout', 'messages', 'search', 'api'] as $name) {
        $callback = RateLimiter::limiter($name);
        expect($callback)->toBeCallable("limiter [{$name}] must be registered");

        $limit = $callback(Request::create('/test', 'POST'));
        expect($limit)->toBeInstanceOf(Limit::class, "limiter [{$name}] must resolve a Limit");
    }
});
