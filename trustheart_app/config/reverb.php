<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Laravel Reverb — real-time chat websockets
    |--------------------------------------------------------------------------
    */

    'default' => env('REVERB_SERVER', 'reverb'),

    'servers' => [

        'reverb' => [
            'host' => env('REVERB_HOST', '0.0.0.0'),
            'port' => env('REVERB_PORT', 8080),
            'hostname' => env('REVERB_HOSTNAME'),
            'options' => [],
            'max_request_size' => (int) env('REVERB_MAX_REQUEST_SIZE', 10000),
            'scaling' => [
                'enabled' => (bool) env('REVERB_SCALING_ENABLED', false),
                'channel' => env('REVERB_SCALING_CHANNEL', 'reverb'),
                'server' => [
                    'url' => env('REDIS_URL', 'tcp://127.0.0.1:6379'),
                    'channel_prefix' => env('REVERB_SCALING_PREFIX', 'reverb'),
                ],
            ],
            'pulse_ingest_interval' => env('REVERB_PULSE_INGEST_INTERVAL', 15),
        ],

    ],

    'apps' => [

        'loveconnect' => [
            'id' => env('REVERB_APP_ID', 'loveconnect'),
            'name' => env('APP_NAME', 'LoveConnect'),
            'key' => env('REVERB_APP_KEY'),
            'secret' => env('REVERB_APP_SECRET'),
            'allowed_origins' => explode(',', env('REVERB_ALLOWED_ORIGINS', '*')),
            'ping_interval' => (int) env('REVERB_PING_INTERVAL', 60),
            'max_message_size' => (int) env('REVERB_MAX_MESSAGE_SIZE', 10000),
        ],

    ],

];
