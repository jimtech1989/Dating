<?php

namespace App\Services\Email;

use Illuminate\Support\Facades\Http;

/**
 * Shared plumbing for JSON/REST email APIs. Subclasses implement deliver()
 * with their own wire format and endpoint.
 */
abstract class ApiEmailProvider extends BaseEmailProvider
{
    /** @param  array<string, string>  $headers */
    protected function api(string $method, string $url, array $payload = [], array $headers = [])
    {
        return Http::withHeaders($headers)
            ->timeout(30)
            ->retry(2, 500)
            ->$method($url, $payload);
    }

    /** @param  array<string, string>  $headers */
    protected function authorized(array $headers = [], string $scheme = 'Bearer'): array
    {
        return $headers + ['Authorization' => $scheme.' '.($this->config['key'] ?? '')];
    }
}
