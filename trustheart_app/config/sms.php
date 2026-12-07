<?php

/*
|--------------------------------------------------------------------------
| SMS providers — 20 pluggable drivers behind App\Services\Sms\Contracts\SmsSender
|--------------------------------------------------------------------------
|
| Per-country routing + fallback rotation. Keys are merged from the encrypted
| settings store at runtime (installer + admin UI).
|
*/

return [

    'default' => env('SMS_DEFAULT_PROVIDER', 'africastalking'),

    'sender_id' => env('SMS_SENDER_ID', 'LOVECONNECT'),

    'routing' => [
        // ISO country code => ordered provider chain
        'KE' => ['africastalking', 'safaricom', 'twilio', 'termii'],
        'NG' => ['termii', 'sendchamp', 'twilio', 'africastalking'],
        'GH' => ['hubtel', 'arkesel', 'twilio'],
        'UG' => ['africastalking', 'twilio'],
        'TZ' => ['africastalking', 'twilio'],
        'ZA' => ['bulk_sms', 'twilio', 'clickatell'],
        'GB' => ['twilio', 'infobip', 'messagebird'],
        'US' => ['twilio', 'sinch', 'vonage'],
        'CA' => ['twilio', 'sinch'],
        'AE' => ['twilio', 'infobip', 'semaphore'],
        '*' => ['twilio', 'vonage', 'infobip'],
    ],

    'fallback_order' => ['africastalking', 'twilio', 'vonage', 'infobip', 'termii'],

    'otp_priority' => true, // OTP traffic always uses the top of the chain

    'providers' => [

        'africastalking' => [
            'driver' => App\Services\Sms\Drivers\AfricasTalkingDriver::class,
            'label' => "Africa's Talking",
            'username' => env('AFRICASTALKING_USERNAME'),
            'key' => env('AFRICASTALKING_API_KEY'),
            'base_url' => 'https://api.africastalking.com/version1/messaging',
        ],

        'twilio' => [
            'driver' => App\Services\Sms\Drivers\TwilioDriver::class,
            'label' => 'Twilio',
            'sid' => env('TWILIO_SID'),
            'token' => env('TWILIO_TOKEN'),
            'from' => env('TWILIO_FROM'),
            'base_url' => 'https://api.twilio.com/2010-04-01',
        ],

        'vonage' => [
            'driver' => App\Services\Sms\Drivers\VonageDriver::class,
            'label' => 'Vonage (Nexmo)',
            'key' => env('VONAGE_API_KEY'),
            'secret' => env('VONAGE_API_SECRET'),
            'base_url' => 'https://rest.nexmo.com/sms/json',
        ],

        'infobip' => [
            'driver' => App\Services\Sms\Drivers\InfobipDriver::class,
            'label' => 'Infobip',
            'base_url' => env('INFOBIP_BASE_URL', 'https://api.infobip.com'),
            'key' => env('INFOBIP_API_KEY'),
        ],

        'messagebird' => [
            'driver' => App\Services\Sms\Drivers\MessageBirdDriver::class,
            'label' => 'MessageBird',
            'key' => env('MESSAGEBIRD_API_KEY'),
            'base_url' => 'https://rest.messagebird.com/messages',
        ],

        'clickatell' => [
            'driver' => App\Services\Sms\Drivers\ClickatellDriver::class,
            'label' => 'Clickatell',
            'key' => env('CLICKATELL_API_KEY'),
            'base_url' => 'https://platform.clickatell.com/messages',
        ],

        'sinch' => [
            'driver' => App\Services\Sms\Drivers\SinchDriver::class,
            'label' => 'Sinch',
            'key' => env('SINCH_API_KEY'),
            'secret' => env('SINCH_API_SECRET'),
            'base_url' => 'https://sms.sinch.com/v1',
        ],

        'textlocal' => [
            'driver' => App\Services\Sms\Drivers\TextLocalDriver::class,
            'label' => 'TextLocal',
            'key' => env('TEXTLOCAL_API_KEY'),
            'base_url' => 'https://api.textlocal.com/send/',
        ],

        'bulksms' => [
            'driver' => App\Services\Sms\Drivers\BulkSmsDriver::class,
            'label' => 'BulkSMS',
            'username' => env('BULKSMS_USERNAME'),
            'password' => env('BULKSMS_PASSWORD'),
            'base_url' => 'https://api.bulksms.com/v1/messages',
        ],

        'termii' => [
            'driver' => App\Services\Sms\Drivers\TermiiDriver::class,
            'label' => 'Termii',
            'key' => env('TERMII_API_KEY'),
            'base_url' => 'https://termii.com/api/sms/send',
        ],

        'kudisms' => [
            'driver' => App\Services\Sms\Drivers\KudiSmsDriver::class,
            'label' => 'KudiSMS',
            'key' => env('KUDISMS_API_KEY'),
            'base_url' => 'https://kudisms.com/api/sms',
        ],

        'sendchamp' => [
            'driver' => App\Services\Sms\Drivers\SendchampDriver::class,
            'label' => 'Sendchamp',
            'key' => env('SENDCHAMP_API_KEY'),
            'base_url' => 'https://api.sendchamp.com/v1',
        ],

        'hubtel' => [
            'driver' => App\Services\Sms\Drivers\HubtelDriver::class,
            'label' => 'Hubtel',
            'client_id' => env('HUBTEL_CLIENT_ID'),
            'client_secret' => env('HUBTEL_CLIENT_SECRET'),
            'base_url' => 'https://sms.hubtel.com/v1/messages/send',
        ],

        'arkesel' => [
            'driver' => App\Services\Sms\Drivers\ArkeselDriver::class,
            'label' => 'Arkesel',
            'key' => env('ARKESEL_API_KEY'),
            'base_url' => 'https://sms.arkesel.com/api',
        ],

        'safaricom' => [
            'driver' => App\Services\Sms\Drivers\SafaricomBulkDriver::class,
            'label' => 'Safaricom Bulk SMS',
            'key' => env('SAFARICOM_BULK_KEY'),
            'secret' => env('SAFARICOM_BULK_SECRET'),
            'shortcode' => env('SAFARICOM_BULK_SHORTCODE'),
            'base_url' => 'https://api.safaricom.co.ke',
        ],

        'movetech' => [
            'driver' => App\Services\Sms\Drivers\MovetechDriver::class,
            'label' => 'Movetech',
            'username' => env('MOVETECH_USERNAME'),
            'password' => env('MOVETECH_PASSWORD'),
            'base_url' => 'https://www.movetech.co.ke/api/sms',
        ],

        'celcom' => [
            'driver' => App\Services\Sms\Drivers\CelcomDriver::class,
            'label' => 'Celcom Africa',
            'username' => env('CELCOM_USERNAME'),
            'password' => env('CELCOM_PASSWORD'),
            'base_url' => 'https://sms.celcomafrica.com/api/services/sendsms',
        ],

        'telkom' => [
            'driver' => App\Services\Sms\Drivers\TelkomDriver::class,
            'label' => 'Telkom KE Gateway',
            'key' => env('TELKOM_API_KEY'),
            'base_url' => 'https://sms.telkom.co.ke/api',
        ],

        'semaphore' => [
            'driver' => App\Services\Sms\Drivers\SemaphoreDriver::class,
            'label' => 'Semaphore',
            'key' => env('SEMAPHORE_API_KEY'),
            'base_url' => 'https://api.semaphore.co/api/v4/messages',
        ],

        'nexmo_ke' => [
            'driver' => App\Services\Sms\Drivers\NexmoKeDriver::class,
            'label' => 'Nexmo-KE',
            'key' => env('NEXMO_KE_KEY'),
            'secret' => env('NEXMO_KE_SECRET'),
            'base_url' => 'https://ke.nexmo.com/sms/json',
        ],

    ],

];
