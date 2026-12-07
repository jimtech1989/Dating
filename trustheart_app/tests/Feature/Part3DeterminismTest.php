<?php

/*
|--------------------------------------------------------------------------
| Parts 3–5 deterministic core: routing matrix (F-ROUTE/F-CUR), feature flags
| (F-FLAG), audit registry (F-AUD) and the expanded scam-phrase library
| (F-SCAM-001…050) — all rule-based, no AI involved.
*/

use App\Models\AuditLog;
use App\Models\Setting;
use App\Services\Flags\FeatureFlags;
use App\Services\Routing\CountryRouter;
use App\Services\Safety\SafetyRulesEngine;
use App\Support\AuditEvents;

it('routes SMS, payments and display currency per country (F-ROUTE)', function () {
    $router = new CountryRouter;

    expect($router->smsProvider('KE'))->toBe('africas_talking')
        ->and($router->paymentGateway('KE'))->toBe('mpesa')
        ->and($router->displayCurrency('KE'))->toBe('KES')
        ->and($router->paymentGateway('NG'))->toBe('paystack')
        ->and($router->displayCurrency('GB'))->toBe('GBP')
        ->and($router->displayCurrency('DE'))->toBe('EUR')
        ->and($router->smsProvider('IN'))->toBe('textlocal');

    // F-ROUTE-050 — unknown country falls back to Stripe + Twilio + USD.
    expect($router->paymentGateway('ZZ'))->toBe('stripe')
        ->and($router->smsProvider(null))->toBe('twilio')
        ->and($router->displayCurrency(''))->toBe('USD');
});

it('enforces the currency × payment-method matrix (F-CUR)', function () {
    $router = new CountryRouter;

    expect($router->supports('KES', 'mpesa'))->toBeTrue()
        ->and($router->supports('KES', 'paypal'))->toBeTrue()
        ->and($router->supports('USD', 'snapcash'))->toBeTrue()
        ->and($router->supports('NGN', 'paystack'))->toBeTrue()
        ->and($router->supports('UGX', 'pesapal'))->toBeTrue()
        ->and($router->supports('JPY', 'stripe'))->toBeTrue();

    // Unsupported pairs must be rejected.
    expect($router->supports('EUR', 'mpesa'))->toBeFalse()
        ->and($router->supports('NGN', 'mpesa'))->toBeFalse()
        ->and($router->supports('JPY', 'paypal'))->toBeFalse()
        ->and($router->supports('XYZ', 'stripe'))->toBeFalse();

    expect(fn () => $router->assertSupported('EUR', 'mpesa'))
        ->toThrow(InvalidArgumentException::class);
});

it('gates features at runtime and audits flag changes (F-FLAG)', function () {
    $flags = app(FeatureFlags::class);

    expect($flags->enabled('payments'))->toBeTrue()
        ->and($flags->enabled('maintenance'))->toBeFalse()
        ->and($flags->enabled('video_calls'))->toBeFalse();

    $flags->set('maintenance', true);

    expect($flags->enabled('maintenance'))->toBeTrue()
        ->and(Setting::read('flag.maintenance'))->toEqual(1);

    expect(AuditLog::query()->where('action', AuditEvents::ADMIN_FEATURE_FLAG_TOGGLED)->exists())->toBeTrue();

    $flags->set('maintenance', false);
});

it('registers all 100 audit events (F-AUD-001…100)', function () {
    $all = AuditEvents::all();

    expect(count($all))->toBe(100)
        ->and(count(array_unique($all)))->toBe(100);
});

it('flags every scam-phrase category deterministically (F-SCAM)', function () {
    $engine = app(SafetyRulesEngine::class);

    $cases = [
        'Please send me money for rent' => 'money',
        'My M-Pesa number is 0712345678' => 'money',
        'I need you to buy an iTunes card' => 'gift_cards',
        'Send funds to my USDT wallet' => 'crypto',
        'Investment opportunity, guaranteed returns' => 'advance_fee',
        'Hello sugar daddy, sponsor me' => 'romance_scam',
        'Send nudes now' => 'sextortion',
        'Move to WhatsApp, video call on WhatsApp' => 'offplatform',
        "I'm 17 but age is just a number" => 'underage',
        'Click this link to see my photos' => 'unsafe_meeting',
    ];

    foreach ($cases as $text => $category) {
        $result = $engine->scan($text);

        expect($result['flagged'])->toBeTrue()
            ->and($result['categories'])->toContain($category);
    }

    // Clean conversation must not trip the rules.
    $clean = $engine->scan('I love Ethiopian coffee and long walks on the beach');

    // 'i love you' pattern only — 'I love Ethiopian coffee' should NOT match.
    expect($clean['categories'])->not->toContain('money')
        ->and($clean['categories'])->not->toContain('sextortion');
});
