<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use App\Support\AwsSigV4;

class BedrockProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $region = (string) env('AWS_REGION', 'us-east-1');
        $modelId = $payload['model'] ?? 'anthropic.claude-3-haiku-20240307-v1:0';

        $response = AwsSigV4::request(
            'POST',
            'bedrock-runtime',
            $region,
            "/model/{$modelId}/invoke",
            [
                'anthropic_version' => 'bedrock-2023-05-31',
                'max_tokens' => (int) ($payload['max_tokens'] ?? 1024),
                'messages' => [
                    ['role' => 'user', 'content' => $payload['prompt'] ?? ''],
                ],
            ],
        );

        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Bedrock error '.$response->status().': '.$response->body()];
        }

        $json = $response->json();

        return $this->text(
            (string) data_get($json, 'content.0.text', ''),
            (int) data_get($json, 'usage.input_tokens', 0),
            (int) data_get($json, 'usage.output_tokens', 0),
        );
    }
}
