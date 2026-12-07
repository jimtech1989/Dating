<?php

namespace App\Services\Email\Providers;

class OutlookProvider extends SmtpProvider
{
    protected function smtpConfig(): array
    {
        return [
            'transport' => 'smtp',
            'host' => 'smtp.office365.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => $this->config['username'] ?? env('OUTLOOK_USERNAME'),
            'password' => $this->config['password'] ?? env('OUTLOOK_PASSWORD'),
        ];
    }

    public function isConfigured(): bool
    {
        return filled($this->config['username'] ?? env('OUTLOOK_USERNAME'));
    }
}
