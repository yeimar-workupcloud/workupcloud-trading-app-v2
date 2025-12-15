<?php

declare(strict_types=1);

namespace App\Services\Integrations\Perplexity;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\Http;

final readonly class PerplexityClient
{
    public function __construct(
        private string $apiKey,
        private string $baseUrl,
        private int $timeout = 30
    ) {}

    /**
     * A simple shortcut for the most common use case (simple chat).
     *
     * @param  string  $prompt  The user's prompt.
     * @return string|null The assistant's response content.
     */
    public function chat(string $prompt, $model = null): ?string
    {
        // Use a default model for the simple chat
        return $this->chatBuilder()
            ->model($model ?? 'sonar-pro')
            ->ask($prompt);
    }

    /**
     * Start a fluent chat request by specifying the model.
     *
     * @param  string  $modelName  The model to use (e.g., 'llama-3-sonar-large-32k-online').
     */
    public function model(string $modelName): ChatBuilder
    {
        return $this->chatBuilder()->model($modelName);
    }

    /**
     * Start a fluent chat request with a system prompt.
     *
     * @param  string  $message  The system prompt message.
     */
    public function system(string $message): ChatBuilder
    {
        return $this->chatBuilder()->system($message);
    }

    /**
     * Pass-through to the Http facade's fake method for testing.
     */
    public function fake(array $responses = []): HttpFactory
    {
        if ($responses === []) {
            return Http::fake();
        }

        $fakedResponses = [];
        foreach ($responses as $endpoint => $response) {
            // Allow faking with full URL or just endpoint
            $url = str_starts_with((string) $endpoint, 'http') ? $endpoint : $this->baseUrl.'/'.$endpoint;
            $fakedResponses[$url] = $response;
        }

        return Http::fake($fakedResponses);
    }

    /**
     * Create a new ChatBuilder instance.
     */
    private function chatBuilder(): ChatBuilder
    {
        // Use Laravel's HTTP client
        $pendingRequest = Http::withToken($this->apiKey)
            ->baseUrl($this->baseUrl)
            ->acceptJson()
            ->contentType('application/json')
            ->timeout($this->timeout);

        return new ChatBuilder($pendingRequest);
    }
}
