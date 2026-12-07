<?php

namespace App\Services\Email\Providers;

class ZohoProvider extends SmtpProvider
{
    protected function smtpConfig(): array
    {
        return [
            'transport' => 'smtp',
            'host' => 'smtp.zoho.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => $this->config['username'] ?? env('ZOHO_USERNAME'),
            'password' => $this->config['password'] ?? env('ZOHO_PASSWORD'),
        ];
    }

    public function isConfigured(): bool
    {
        return filled($this->config['username'] ?? env('ZOHO_USERNAME'));
    }
}
