<?php

namespace App\Services\Email\Providers;

use App\Services\Email\BaseEmailProvider;
use App\Services\Email\EmailMessage;
use App\Services\Email\EmailResult;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

/**
 * Generic SMTP transport. Gmail/Zoho/Outlook providers extend this class and
 * only supply their own SMTP credentials.
 */
class SmtpProvider extends BaseEmailProvider
{
    /** @return array<string, mixed> */
    protected function smtpConfig(): array
    {
        return [
            'transport' => 'smtp',
            'host' => $this->config['host'] ?? env('MAIL_HOST'),
            'port' => (int) ($this->config['port'] ?? env('MAIL_PORT', 587)),
            'encryption' => $this->config['encryption'] ?? env('MAIL_ENCRYPTION', 'tls'),
            'username' => $this->config['username'] ?? env('MAIL_USERNAME'),
            'password' => $this->config['password'] ?? env('MAIL_PASSWORD'),
        ];
    }

    public function isConfigured(): bool
    {
        return filled($this->smtpConfig()['host']);
    }

    protected function deliver(EmailMessage $message): EmailResult
    {
        $mailer = Mail::build($this->smtpConfig());

        $mailer->html($message->html, function (Message $m) use ($message) {
            $m->to($message->to)
                ->subject($message->subject)
                ->from($message->from ?? config('mail.from.address'), $message->fromName ?? config('mail.from.name'));

            if ($message->unsubscribeUrl !== null) {
                $m->getHeaders()->addTextHeader('List-Unsubscribe', '<'.$message->unsubscribeUrl.'>');
            }

            foreach ($message->headers as $name => $value) {
                $m->getHeaders()->addTextHeader($name, $value);
            }
        });

        return new EmailResult(ok: true, messageId: null);
    }
}
