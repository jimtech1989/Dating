<?php

/*
|--------------------------------------------------------------------------
| Payment gateways (all optional, individually toggleable in admin)
|--------------------------------------------------------------------------
*/

return [

    'default' => env('PAYMENTS_DEFAULT_GATEWAY', 'mpesa'),

    'base_currency' => env('PAYMENTS_CURRENCY_BASE', 'KES'),

    'test_mode' => (bool) env('PAYMENTS_TEST_MODE', true),

    /*
    | Gateway priority / fallback order used by the PaymentManager when a
    | gateway is down or disabled at charge time.
    */
    'priority' => ['mpesa', 'stripe', 'paypal', 'paystack', 'pesapal', 'snapcashpay'],

    'gateways' => [

        'stripe' => [
            'enabled' => true,
            'label' => 'Stripe (Cards, Apple/Google Pay)',
            'supports' => ['cards', 'wallets', 'subscriptions', 'refunds'],
            'key' => env('STRIPE_KEY'),
            'secret' => env('STRIPE_SECRET'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
            'api_base' => 'https://api.stripe.com/v1',
        ],

        'paypal' => [
            'enabled' => true,
            'label' => 'PayPal Checkout',
            'supports' => ['paypal', 'subscriptions', 'refunds'],
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'secret' => env('PAYPAL_SECRET'),
            'mode' => env('PAYPAL_MODE', 'sandbox'),
            'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
        ],

        'mpesa' => [
            'enabled' => true,
            'label' => 'M-Pesa (Safaricom Daraja)',
            'supports' => ['stk_push', 'c2b', 'b2c', 'status_query'],
            'consumer_key' => env('MPESA_CONSUMER_KEY'),
            'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
            'shortcode' => env('MPESA_SHORTCODE', '174379'),
            'passkey' => env('MPESA_PASSKEY'),
            'env' => env('MPESA_ENV', 'sandbox'),
            'callback_url' => env('MPESA_CALLBACK_URL'),
        ],

        'pesapal' => [
            'enabled' => true,
            'label' => 'Pesapal',
            'supports' => ['hosted_checkout', 'ipn'],
            'consumer_key' => env('PESAPAL_CONSUMER_KEY'),
            'consumer_secret' => env('PESAPAL_CONSUMER_SECRET'),
            'env' => env('PESAPAL_ENV', 'sandbox'),
        ],

        'paystack' => [
            'enabled' => true,
            'label' => 'Paystack (Cards, Bank, USSD)',
            'supports' => ['cards', 'bank', 'ussd', 'subscriptions', 'refunds'],
            'public_key' => env('PAYSTACK_PUBLIC_KEY'),
            'secret_key' => env('PAYSTACK_SECRET_KEY'),
        ],

        'snapcashpay' => [
            'enabled' => true,
            'label' => 'SnapCashPay',
            'supports' => ['hosted_redirect', 'webhook'],
            'merchant_id' => env('SNAPCASHPAY_MERCHANT_ID'),
            'secret' => env('SNAPCASHPAY_SECRET'),
        ],

    ],

    /*
    | Fraud velocity checks on payments.
    */
    'velocity' => [
        'max_charges_per_hour' => 10,
        'max_charges_per_day' => 30,
        'max_amount_kes_per_day' => 200000,
    ],

    'idempotency' => [
        'header' => 'Idempotency-Key',
        'cache_hours' => 24,
    ],

];
