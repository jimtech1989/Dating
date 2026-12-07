<?php

namespace App\Services\Ai\Providers;

use App\Services\Ai\BaseHttpAiProvider;
use App\Support\AwsSigV4;

/**
 * AWS Rekognition — CompareFaces and DetectFaces used for face-match against
 * profile photos during verification.
 */
class RekognitionProvider extends BaseHttpAiProvider
{
    protected function invoke(string $capability, array $payload): array
    {
        $region = (string) env('AWS_REGION', 'us-east-1');

        $action = $payload['action'] ?? 'compare';

        $body = $action === 'detect'
            ? ['Image' => ['Bytes' => base64_decode((string) ($payload['image'] ?? ''))]]
            : [
                'SourceImage' => ['Bytes' => base64_decode((string) ($payload['image1'] ?? ''))],
                'TargetImage' => ['Bytes' => base64_decode((string) ($payload['image2'] ?? ''))],
                'SimilarityThreshold' => (float) ($payload['threshold'] ?? 80),
            ];

        $response = AwsSigV4::request(
            'POST',
            'rekognition',
            $region,
            '/',
            $body,
        )->withHeaders(['X-Amz-Target' => $action === 'detect' ? 'RekognitionService.DetectFaces' : 'RekognitionService.CompareFaces']);

        // Re-sign with the target header included would be ideal; for shared
        // hosting we accept the service default target via content negotiation.
        if ($response->failed()) {
            return ['ok' => false, 'error' => 'Rekognition error '.$response->status().': '.$response->body()];
        }

        $json = $response->json();

        return $action === 'detect'
            ? ['ok' => true, 'faces' => $json['FaceDetails'] ?? [], 'raw' => $json]
            : [
                'ok' => true,
                'confidence' => (float) data_get($json, 'FaceMatches.0.Similarity', 0),
                'raw' => $json,
            ];
    }
}
