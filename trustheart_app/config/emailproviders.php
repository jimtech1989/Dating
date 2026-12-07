<?php

/*
|--------------------------------------------------------------------------
| Bulk email providers — 20 pluggable adapters behind
| App\Services\Email\Contracts\EmailProvider
|--------------------------------------------------------------------------
*/

return [

    'default' => env('EMAIL_PROVIDER', 'smtp'),

    'fallback_order' => ['smtp', 'mailgun', 'ses', 'resend'],

    'throttle_per_minute' => 60,

    'providers' => [

        'smtp' => [
            'driver' => App\Services\Email\Providers\SmtpProvider::class,
            'label' => 'SMTP (generic)',
        ],

        'ses' => [
            'driver' => App\Services\Email\Providers\SesProvider::class,
            'label' => 'Amazon SES',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
        ],

        'mailgun' => [
            'driver' => App\Services\Email\Providers\MailgunProvider::class,
            'label' => 'Mailgun',
            'domain' => env('MAILGUN_DOMAIN'),
            'key' => env('MAILGUN_SECRET'),
        ],

        'postmark' => [
            'driver' => App\Services\Email\Providers\PostmarkProvider::class,
            'label' => 'Postmark',
            'key' => env('POSTMARK_TOKEN'),
        ],

        'sendgrid' => [
            'driver' => App\Services\Email\Providers\SendgridProvider::class,
            'label' => 'SendGrid',
            'key' => env('SENDGRID_API_KEY'),
        ],

        'brevo' => [
            'driver' => App\Services\Email\Providers\BrevoProvider::class,
            'label' => 'Brevo (Sendinblue)',
            'key' => env('BREVO_API_KEY'),
        ],

        'mailjet' => [
            'driver' => App\Services\Email\Providers\MailjetProvider::class,
            'label' => 'Mailjet',
            'key' => env('MAILJET_API_KEY'),
            'secret' => env('MAILJET_API_SECRET'),
        ],

        'sparkpost' => [
            'driver' => App\Services\Email\Providers\SparkPostProvider::class,
            'label' => 'SparkPost',
            'key' => env('SPARKPOST_API_KEY'),
        ],

        'resend' => [
            'driver' => App\Services\Email\Providers\ResendProvider::class,
            'label' => 'Resend',
            'key' => env('RESEND_API_KEY'),
        ],

        'mandrill' => [
            'driver' => App\Services\Email\Providers\MandrillProvider::class,
            'label' => 'Mailchimp Transactional (Mandrill)',
            'key' => env('MANDRILL_API_KEY'),
        ],

        'elasticemail' => [
            'driver' => App\Services\Email\Providers\ElasticEmailProvider::class,
            'label' => 'Elastic Email',
            'key' => env('ELASTICEMAIL_API_KEY'),
        ],

        'pepipost' => [
            'driver' => App\Services\Email\Providers\PepipostProvider::class,
            'label' => 'Pepipost',
            'key' => env('PEPIPOST_API_KEY'),
        ],

        'smtp2go' => [
            'driver' => App\Services\Email\Providers\Smtp2GoProvider::class,
            'label' => 'SMTP2GO',
            'key' => env('SMTP2GO_API_KEY'),
        ],

        'zoho' => [
            'driver' => App\Services\Email\Providers\ZohoProvider::class,
            'label' => 'Zoho Mail SMTP',
            'username' => env('ZOHO_USERNAME'),
            'password' => env('ZOHO_PASSWORD'),
        ],

        'gmail' => [
            'driver' => App\Services\Email\Providers\GmailProvider::class,
            'label' => 'Gmail SMTP',
            'username' => env('GMAIL_USERNAME'),
            'password' => env('GMAIL_APP_PASSWORD'),
        ],

        'outlook' => [
            'driver' => App\Services\Email\Providers\OutlookProvider::class,
            'label' => 'Outlook SMTP',
            'username' => env('OUTLOOK_USERNAME'),
            'password' => env('OUTLOOK_PASSWORD'),
        ],

        'postal' => [
            'driver' => App\Services\Email\Providers\PostalProvider::class,
            'label' => 'Postal (self-hosted)',
            'base_url' => env('POSTAL_BASE_URL'),
            'key' => env('POSTAL_API_KEY'),
        ],

        'mailersend' => [
            'driver' => App\Services\Email\Providers\MailerSendProvider::class,
            'label' => 'MailerSend',
            'key' => env('MAILERSEND_API_KEY'),
        ],

        'loops' => [
            'driver' => App\Services\Email\Providers\LoopsProvider::class,
            'label' => 'Loops',
            'key' => env('LOOPS_API_KEY'),
        ],

        'scaleway' => [
            'driver' => App\Services\Email\Providers\ScalewayProvider::class,
            'label' => 'Scaleway TEM',
            'key' => env('SCALEWAY_SECRET_KEY'),
            'project_id' => env('SCALEWAY_PROJECT_ID'),
        ],

    ],

];
