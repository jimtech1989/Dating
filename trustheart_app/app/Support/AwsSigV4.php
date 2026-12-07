<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;

/**
 * Minimal AWS Signature Version 4 signer for Bedrock and Rekognition calls
 * made without the full AWS SDK (shared-hosting friendly).
 */
class AwsSigV4
{
    /**
     * @param  array<string, mixed>  $payload
     * @return \Illuminate\Http\Client\Response
     */
    public static function request(
        string $method,
        string $service,
        string $region,
        string $uri,
        array $payload = [],
        ?string $key = null,
        ?string $secret = null,
    ) {
        $key ??= (string) config('services.aws.key', config('ai.providers.bedrock.key'));
        $secret ??= (string) config('services.aws.secret', env('AWS_SECRET_ACCESS_KEY'));

        $host = self::hostFor($service, $region);
        $url = "https://{$host}{$uri}";
        $body = json_encode($payload, JSON_THROW_ON_ERROR);
        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');

        $headers = [
            'content-type' => 'application/json',
            'host' => $host,
            'x-amz-date' => $amzDate,
        ];

        ksort($headers);
        $canonicalHeaders = '';
        foreach ($headers as $k => $v) {
            $canonicalHeaders .= $k.':'.trim((string) $v)."\n";
        }
        $signedHeaders = implode(';', array_keys($headers));

        $canonicalRequest = implode("\n", [
            strtoupper($method),
            $uri,
            '',
            $canonicalHeaders,
            $signedHeaders,
            hash('sha256', $body),
        ]);

        $scope = "{$dateStamp}/{$region}/{$service}/aws4_request";
        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $scope,
            hash('sha256', $canonicalRequest),
        ]);

        $kDate = hash_hmac('sha256', $dateStamp, 'AWS4'.$secret, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', $service, $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $headers['Authorization'] = sprintf(
            'AWS4-HMAC-SHA256 Credential=%s/%s, SignedHeaders=%s, Signature=%s',
            $key,
            $scope,
            $signedHeaders,
            $signature
        );

        return Http::withHeaders($headers)
            ->timeout((int) config('ai.timeout_seconds', 30))
            ->send($method, $url, ['body' => $body]);
    }

    public static function hostFor(string $service, string $region): string
    {
        return match ($service) {
            'bedrock-runtime' => "bedrock-runtime.{$region}.amazonaws.com",
            'rekognition' => "rekognition.{$region}.amazonaws.com",
            default => "{$service}.{$region}.amazonaws.com",
        };
    }
}
