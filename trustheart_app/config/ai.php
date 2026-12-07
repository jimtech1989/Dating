<?php

/*
|--------------------------------------------------------------------------
| AI providers — 20 pluggable adapters behind App\Services\Ai\Contracts\AiProvider
|--------------------------------------------------------------------------
|
| Each entry: driver class, capability flags, key lookup, quota (calls/day).
| Routing: config('ai.routing') maps a capability to a primary provider with
| an automatic fallback chain. Keys are stored encrypted in settings and
| merged over the env defaults at runtime by App\Services\Ai\AiManager.
|
*/

return [

    'default' => env('AI_DEFAULT_PROVIDER', 'openai'),

    'routing' => [
        'translate' => ['openai', 'gemini', 'mistral'],
        'moderate' => ['sightengine', 'openai', 'anthropic'],
        'face_verify' => ['facepp', 'rekognition', 'clarifai'],
        'caption' => ['gemini', 'openai', 'clarifai'],
        'recommend' => ['openai', 'cohere', 'together'],
        'fraud_score' => ['anthropic', 'openai', 'groq'],
        'chatbot' => ['anthropic', 'openai', 'groq'],
        'summarize' => ['openai', 'mistral', 'cohere'],
        'voice_transcribe' => ['deepgram', 'assemblyai'],
        'voice_synth' => ['elevenlabs', 'deepgram'],
        'nsfw_check' => ['sightengine', 'clarifai'],
        'deepfake_check' => ['sightengine', 'facepp'],
    ],

    'timeout_seconds' => 30,
    'retry_times' => 2,
    'cache_ttl_minutes' => 60,

    'providers' => [

        'openai' => [
            'driver' => App\Services\Ai\Providers\OpenAiProvider::class,
            'label' => 'OpenAI',
            'capabilities' => ['translate', 'moderate', 'caption', 'recommend', 'fraud_score', 'chatbot', 'summarize'],
            'key' => env('OPENAI_API_KEY'),
            'base_url' => 'https://api.openai.com/v1',
            'quota_per_day' => 10000,
        ],

        'anthropic' => [
            'driver' => App\Services\Ai\Providers\AnthropicProvider::class,
            'label' => 'Anthropic Claude',
            'capabilities' => ['moderate', 'fraud_score', 'chatbot', 'summarize'],
            'key' => env('ANTHROPIC_API_KEY'),
            'base_url' => 'https://api.anthropic.com/v1',
            'quota_per_day' => 10000,
        ],

        'gemini' => [
            'driver' => App\Services\Ai\Providers\GeminiProvider::class,
            'label' => 'Google Gemini',
            'capabilities' => ['translate', 'caption', 'moderate', 'chatbot'],
            'key' => env('GEMINI_API_KEY'),
            'base_url' => 'https://generativelanguage.googleapis.com/v1beta',
            'quota_per_day' => 10000,
        ],

        'azure_openai' => [
            'driver' => App\Services\Ai\Providers\AzureOpenAiProvider::class,
            'label' => 'Azure OpenAI',
            'capabilities' => ['translate', 'moderate', 'chatbot', 'summarize'],
            'key' => env('AZURE_OPENAI_KEY'),
            'base_url' => env('AZURE_OPENAI_ENDPOINT', 'https://openai.azure.com'),
            'quota_per_day' => 10000,
        ],

        'bedrock' => [
            'driver' => App\Services\Ai\Providers\BedrockProvider::class,
            'label' => 'AWS Bedrock',
            'capabilities' => ['chatbot', 'summarize', 'recommend'],
            'key' => env('AWS_ACCESS_KEY_ID'),
            'base_url' => 'https://bedrock-runtime.us-east-1.amazonaws.com',
            'quota_per_day' => 10000,
        ],

        'mistral' => [
            'driver' => App\Services\Ai\Providers\MistralProvider::class,
            'label' => 'Mistral AI',
            'capabilities' => ['translate', 'chatbot', 'summarize'],
            'key' => env('MISTRAL_API_KEY'),
            'base_url' => 'https://api.mistral.ai/v1',
            'quota_per_day' => 10000,
        ],

        'cohere' => [
            'driver' => App\Services\Ai\Providers\CohereProvider::class,
            'label' => 'Cohere',
            'capabilities' => ['recommend', 'summarize', 'moderate'],
            'key' => env('COHERE_API_KEY'),
            'base_url' => 'https://api.cohere.com/v2',
            'quota_per_day' => 10000,
        ],

        'groq' => [
            'driver' => App\Services\Ai\Providers\GroqProvider::class,
            'label' => 'Groq',
            'capabilities' => ['chatbot', 'summarize', 'fraud_score'],
            'key' => env('GROQ_API_KEY'),
            'base_url' => 'https://api.groq.com/openai/v1',
            'quota_per_day' => 10000,
        ],

        'together' => [
            'driver' => App\Services\Ai\Providers\TogetherProvider::class,
            'label' => 'Together AI',
            'capabilities' => ['chatbot', 'recommend', 'caption'],
            'key' => env('TOGETHER_API_KEY'),
            'base_url' => 'https://api.together.xyz/v1',
            'quota_per_day' => 10000,
        ],

        'fireworks' => [
            'driver' => App\Services\Ai\Providers\FireworksProvider::class,
            'label' => 'Fireworks AI',
            'capabilities' => ['chatbot', 'summarize'],
            'key' => env('FIREWORKS_API_KEY'),
            'base_url' => 'https://api.fireworks.ai/inference/v1',
            'quota_per_day' => 10000,
        ],

        'huggingface' => [
            'driver' => App\Services\Ai\Providers\HuggingFaceProvider::class,
            'label' => 'Hugging Face Inference',
            'capabilities' => ['moderate', 'caption', 'translate'],
            'key' => env('HF_API_TOKEN'),
            'base_url' => 'https://api-inference.huggingface.co',
            'quota_per_day' => 10000,
        ],

        'replicate' => [
            'driver' => App\Services\Ai\Providers\ReplicateProvider::class,
            'label' => 'Replicate',
            'capabilities' => ['caption', 'nsfw_check', 'deepfake_check'],
            'key' => env('REPLICATE_API_TOKEN'),
            'base_url' => 'https://api.replicate.com/v1',
            'quota_per_day' => 10000,
        ],

        'stability' => [
            'driver' => App\Services\Ai\Providers\StabilityProvider::class,
            'label' => 'Stability AI',
            'capabilities' => ['nsfw_check', 'caption'],
            'key' => env('STABILITY_API_KEY'),
            'base_url' => 'https://api.stability.ai/v2beta',
            'quota_per_day' => 10000,
        ],

        'deepgram' => [
            'driver' => App\Services\Ai\Providers\DeepgramProvider::class,
            'label' => 'Deepgram (voice)',
            'capabilities' => ['voice_transcribe', 'voice_synth'],
            'key' => env('DEEPGRAM_API_KEY'),
            'base_url' => 'https://api.deepgram.com/v1',
            'quota_per_day' => 10000,
        ],

        'elevenlabs' => [
            'driver' => App\Services\Ai\Providers\ElevenLabsProvider::class,
            'label' => 'ElevenLabs (voice)',
            'capabilities' => ['voice_synth'],
            'key' => env('ELEVENLABS_API_KEY'),
            'base_url' => 'https://api.elevenlabs.io/v1',
            'quota_per_day' => 10000,
        ],

        'assemblyai' => [
            'driver' => App\Services\Ai\Providers\AssemblyAiProvider::class,
            'label' => 'AssemblyAI',
            'capabilities' => ['voice_transcribe'],
            'key' => env('ASSEMBLYAI_API_KEY'),
            'base_url' => 'https://api.assemblyai.com/v2',
            'quota_per_day' => 10000,
        ],

        'clarifai' => [
            'driver' => App\Services\Ai\Providers\ClarifaiProvider::class,
            'label' => 'Clarifai (vision)',
            'capabilities' => ['caption', 'moderate', 'face_verify'],
            'key' => env('CLARIFAI_API_KEY'),
            'base_url' => 'https://api.clarifai.com/v2',
            'quota_per_day' => 10000,
        ],

        'sightengine' => [
            'driver' => App\Services\Ai\Providers\SightengineProvider::class,
            'label' => 'Sightengine (NSFW / spoof)',
            'capabilities' => ['nsfw_check', 'deepfake_check', 'moderate'],
            'key' => env('SIGHTENGINE_API_KEY'),
            'base_url' => 'https://api.sightengine.com/1.0',
            'quota_per_day' => 10000,
        ],

        'facepp' => [
            'driver' => App\Services\Ai\Providers\FacePlusPlusProvider::class,
            'label' => 'Face++ (face / liveness)',
            'capabilities' => ['face_verify'],
            'key' => env('FACEPP_API_KEY'),
            'base_url' => 'https://api-us.faceplusplus.com/facepp/v3',
            'quota_per_day' => 10000,
        ],

        'rekognition' => [
            'driver' => App\Services\Ai\Providers\RekognitionProvider::class,
            'label' => 'AWS Rekognition (face)',
            'capabilities' => ['face_verify', 'moderate'],
            'key' => env('AWS_ACCESS_KEY_ID'),
            'base_url' => 'https://rekognition.us-east-1.amazonaws.com',
            'quota_per_day' => 10000,
        ],

    ],

];
