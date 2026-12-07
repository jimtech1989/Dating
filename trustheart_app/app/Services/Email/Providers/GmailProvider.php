<?php

namespace App\Services\Email\Providers;

class GmailProvider extends SmtpProvider
{
    protected function smtpConfig(): array
    {
        return [
            'transport' => 'smtp',
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => $this->config['username'] ?? env('GMAIL_USERNAME'),
            'password' => $this->config['password'] ?? env('GMAIL_APP_PASSWORD'),
        ];
    }

    public function isConfigured(): bool
    {
        return filled($this->config['username'] ?? env('GMAIL_USERNAME'));
    }
}
