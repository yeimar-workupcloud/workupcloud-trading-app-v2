<?php

declare(strict_types=1);

namespace App\Services\Integrations\Perplexity;

use App\Services\Integrations\Perplexity\Exceptions\PerplexityApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;

/**
 * @deprecated This class is deprecated. Use the Prism SDK integration (`Prism\Prism\Facades\Prism`) instead.
 */
final class ChatBuilder
{
    private array $payload = [
        'messages' => [],
    ];

    private string $endpoint = '/chat/completions';

    public function __construct(
        private readonly PendingRequest $pendingRequest
    ) {
        // Set a sensible default model
        $this->payload['model'] = 'llama-3-sonar-small-32k-online';
    }

    /**
     * Set the model for the chat completion.
     */
    public function model(string $modelName): self
    {
        $this->payload['model'] = $modelName;

        return $this;
    }

    /**
     * Add a system message to the chat.
     */
    public function system(string $message): self
    {
        // Prepend system message if it's the first one
        array_unshift($this->payload['messages'], ['role' => 'system', 'content' => $message]);

        return $this;
    }

    /**
     * Add a message to the chat history.
     */
    public function message(string $role, string $content): self
    {
        $this->payload['messages'][] = ['role' => $role, 'content' => $content];

        return $this;
    }

    /**
     * Add multiple messages to the chat history.
     *
     * @param  array  $messages  An array of ['role' => '...', 'content' => '...']
     */
    public function history(array $messages): self
    {
        $this->payload['messages'] = array_merge($this->payload['messages'], $messages);

        return $this;
    }

    /**
     * Set the maximum number of tokens to generate.
     */
    public function maxTokens(int $tokens): self
    {
        $this->payload['max_tokens'] = $tokens;

        return $this;
    }

    /**
     * Set the temperature for sampling.
     */
    public function temperature(float $value): self
    {
        $this->payload['temperature'] = $value;

        return $this;
    }

    /**
     * Enable or disable returning citations in the response.
     */
    public function returnCitations(bool $enabled = true): self
    {
        $this->payload['return_citations'] = $enabled;

        return $this;
    }

    /**
     * Enable or disable returning images in the response.
     */
    public function returnImages(bool $enabled = true): self
    {
        $this->payload['return_images'] = $enabled;

        return $this;
    }

    /**
     * Set the search recency filter (e.g., 'day', 'week', 'month').
     */
    public function searchRecencyFilter(string $filter): self
    {
        $this->payload['search_recency_filter'] = $filter;

        return $this;
    }

    // --- TERMINAL METHODS (Execute the request) ---

    /**
     * Add a final user prompt and send the request.
     *
     * @param  string  $prompt  The final user prompt.
     * @return string|null The assistant's message content.
     */
    public function ask(string $prompt): ?string
    {
        $this->payload['messages'][] = ['role' => 'user', 'content' => $prompt];

        $response = $this->sendRequest();

        // Return the content of the first choice
        return $response->json('choices.0.message.content');
    }

    /**
     * Send the request and get the full Illuminate Response.
     *
     * @param  string|null  $prompt  Optional final user prompt.
     * @return Response The raw Illuminate HTTP Response.
     */
    public function get(?string $prompt = null): Response
    {
        if ($prompt) {
            $this->payload['messages'][] = ['role' => 'user', 'content' => $prompt];
        }

        return $this->sendRequest();
    }

    /**
     * Stream the response as Server-Sent Events (SSE).
     *
     * This method sends a request with streaming enabled and yields each
     * chunk of content as it arrives from the API.
     *
     * @param  string  $prompt  The final user prompt.
     * @return \Generator<int, string, mixed, string> Yields content chunks, returns full content.
     */
    public function stream(string $prompt): \Generator
    {
        $this->payload['messages'][] = ['role' => 'user', 'content' => $prompt];
        $this->payload['stream'] = true;

        $fullContent = '';

        try {
            $response = $this->pendingRequest
                ->withOptions(['stream' => true])
                ->post($this->endpoint, $this->payload);

            if (! $response->successful()) {
                throw new PerplexityApiException(
                    $response->json('error.message', 'Unknown API Error'),
                    $response->status()
                );
            }

            $body = $response->toPsrResponse()->getBody();
            $buffer = '';

            while (! $body->eof()) {
                $chunk = $body->read(1024);
                $buffer .= $chunk;

                // Process complete SSE events from buffer
                while (($eventEnd = strpos($buffer, "\n\n")) !== false) {
                    $event = substr($buffer, 0, $eventEnd);
                    $buffer = substr($buffer, $eventEnd + 2);

                    // Parse the SSE event data
                    foreach (explode("\n", $event) as $line) {
                        if (str_starts_with($line, 'data: ')) {
                            $data = substr($line, 6);

                            // Skip [DONE] marker
                            if (trim($data) === '[DONE]') {
                                continue;
                            }

                            $json = json_decode($data, true);
                            if ($json && isset($json['choices'][0]['delta']['content'])) {
                                $content = $json['choices'][0]['delta']['content'];
                                $fullContent .= $content;
                                yield $content;
                            }
                        }
                    }
                }
            }
        } catch (PerplexityApiException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new PerplexityApiException(
                'Streaming error: '.$e->getMessage(),
                500
            );
        }

        return $fullContent;
    }

    /**
     * Executes the HTTP request.
     *
     * @throws PerplexityApiException
     */
    private function sendRequest(): Response
    {
        $response = $this->pendingRequest->post($this->endpoint, $this->payload);

        if (! $response->successful()) {
            // Throw a custom exception
            throw new PerplexityApiException(
                $response->json('error.message', 'Unknown API Error'),
                $response->status()
            );
        }

        return $response;
    }
}
