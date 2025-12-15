<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Data\MessageData;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Copilot\Models\Message;
use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Tickers\Models\Ticker;
use Exception;
use Generator;
use Illuminate\Support\Str;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Streaming\Events\StreamEndEvent;
use Prism\Prism\Streaming\Events\TextDeltaEvent;
use Prism\Prism\Streaming\Events\ThinkingEvent;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\SystemMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;

/**
 * Streams a response from the AI model in real-time using SSE.
 *
 * This action creates a user message, builds context, and streams
 * the AI response chunk by chunk as it's generated.
 */
final class StreamMessageAction
{
    public function __construct(
        private readonly GenerateInsightAction $generateInsight,
    ) {}

    /**
     * Execute streaming message generation.
     *
     * @param ConversationData $conversationData The conversation context
     * @param string $content The user's message content
     * @param string|null $ticker Optional ticker symbol for context
     * @param string $model The AI model to use
     * @return Generator<int, string, mixed, MessageData> Yields content chunks, returns final MessageData
     */
    public function execute(
        ConversationData $conversationData,
        string       $content,
        ?string      $ticker = null,
        string       $model = 'llama-3-sonar-large-32k-online'
    ): Generator {
        $conversation = Conversation::findOrFail($conversationData->id);

        // 1. Save User Message
        $userMessage = $conversation->messages()->create([
            'role' => 'user',
            'content' => $content,
            'model_used' => $model,
        ]);

        // 2. Build context
        $toolCalls = [];
        $generatedInsightId = null;
        $systemContext = $this->buildSystemContext($content, $ticker, $toolCalls, $generatedInsightId);

        // 3. Get conversation history
        $history = $this->getConversationHistory($conversation, $userMessage->id);

        // 4. Stream the response - initialize all variables
        $fullContent = '';
        $thinkingContent = '';
        $inputTokens = 0;
        $outputTokens = 0;
        $cacheWriteTokens = 0;
        $cacheReadTokens = 0;
        $finishReason = null;
        $citations = null;
        $responseMetadata = null;

        try {
            // Build messages for Prism - ensure proper alternation
            $prismMessages = [];
            $prismMessages[] = new SystemMessage($systemContext);

            // Add history messages - already filtered to only user/assistant
            foreach ($history as $msg) {
                if ($msg['role'] === 'user') {
                    $prismMessages[] = new UserMessage($msg['content']);
                } elseif ($msg['role'] === 'assistant') {
                    $prismMessages[] = new AssistantMessage($msg['content']);
                }
            }

            // Add the current user message
            $prismMessages[] = new UserMessage($content);

            // Log message structure for debugging
            \Illuminate\Support\Facades\Log::debug('Prism messages for streaming', [
                'message_count' => count($prismMessages),
                'roles' => array_map(fn($m) => class_basename($m), $prismMessages),
            ]);

            $stream = Prism::text()
                ->using('perplexity', $model)
                ->withMessages($prismMessages)
                ->asStream();

            foreach ($stream as $event) {
                if ($event instanceof TextDeltaEvent) {
                    $chunk = $event->delta;
                    $fullContent .= $chunk;
                    yield ['type' => 'text', 'content' => $chunk];
                }

                if ($event instanceof ThinkingEvent) {
                    $thinkingContent .= $event->delta;
                    yield ['type' => 'thinking', 'content' => $event->delta];
                }

                // Capture all data from StreamEndEvent
                if ($event instanceof StreamEndEvent) {
                    // Capture finish reason
                    $finishReason = $event->finishReason?->name ?? null;

                    // Capture usage data
                    $usage = $event->usage;
                    if ($usage) {
                        $inputTokens = $usage->promptTokens ?? 0;
                        $outputTokens = $usage->completionTokens ?? 0;
                        $cacheWriteTokens = $usage->cacheWriteInputTokens ?? 0;
                        $cacheReadTokens = $usage->cacheReadInputTokens ?? 0;
                    }

                    // Capture citations if available
                    if (property_exists($event, 'citations') && $event->citations !== null) {
                        $citations = $event->citations;
                    }

                    // Capture additional content (search results, etc.)
                    if (property_exists($event, 'additionalContent') && !empty($event->additionalContent)) {
                        $responseMetadata = $event->additionalContent;
                    }

                    \Illuminate\Support\Facades\Log::debug('Stream ended', [
                        'finish_reason' => $finishReason,
                        'input_tokens' => $inputTokens,
                        'output_tokens' => $outputTokens,
                        'cache_write_tokens' => $cacheWriteTokens,
                        'cache_read_tokens' => $cacheReadTokens,
                        'has_citations' => !empty($citations),
                    ]);
                }
            }
        } catch (Exception $e) {
            \Illuminate\Support\Facades\Log::error('Streaming error', [
                'error' => $e->getMessage(),
                'model' => $model,
            ]);
            $errorContent = "I'm having trouble connecting to my knowledge base right now. Please try again later.";
            $fullContent = $errorContent;
            $finishReason = 'error';
            yield $errorContent;
        }

        // 5. Save and return the assistant message with all metadata
        $assistantMessage = $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $fullContent,
            'thinking' => !empty($thinkingContent) ? $thinkingContent : null,
            'tool_calls' => !empty($toolCalls) ? $toolCalls : null,
            'generated_insight_id' => $generatedInsightId,
            'model_used' => $model,
            'finish_reason' => $finishReason,
            'input_tokens' => $inputTokens,
            'output_tokens' => $outputTokens,
            'cache_write_tokens' => $cacheWriteTokens,
            'cache_read_tokens' => $cacheReadTokens,
            'citations' => !empty($citations) ? $citations : null,
            'response_metadata' => !empty($responseMetadata) ? $responseMetadata : null,
        ]);

        // Update conversation activity
        $conversation->update(['last_activity_at' => now()]);

        return MessageData::fromModel($assistantMessage);
    }

    /**
     * Stream response for an existing message (legacy support).
     *
     * This method re-streams an already generated message content
     * for cases where the message was generated without streaming.
     *
     * @param Message $message The message to stream
     * @return Generator<int, string, mixed, void>
     */
    public function streamExisting(Message $message): Generator
    {
        try {
            $stream = Prism::text()
                ->using('perplexity', $message->model_used ?? 'llama-3-sonar-large-32k-online')
                ->withSystemPrompt('You are Antigravity, an advanced financial trading copilot. Repeat the following response exactly as given, maintaining the same formatting and content.')
                ->withPrompt("Please repeat this response: {$message->content}")
                ->asStream();

            foreach ($stream as $event) {
                if ($event instanceof TextDeltaEvent) {
                    yield $event->delta;
                }
            }
        } catch (Exception $e) {
            yield "Error streaming existing message: " . $e->getMessage();
        }
    }

    /**
     * Build the system context with optional tool calls.
     */
    private function buildSystemContext(
        string  $content,
        ?string $ticker,
        array   &$toolCalls,
        ?string &$generatedInsightId
    ): string {
        $systemContext = "You are an advanced financial trading copilot named 'Antigravity'. " .
            'You provide concise, data-backed answers about stocks, crypto, and market analysis. ' .
            'Be direct and actionable in your responses.';

        // Add ticker-specific context
        if ($ticker && $this->shouldGenerateInsight($content, $ticker)) {
            $toolCalls[] = ['name' => 'generate_insight', 'arguments' => ['ticker' => $ticker]];

            try {
                $data = new StoreInsightData(
                    symbol: $ticker,
                    context: [
                        'time_range' => '24h',
                        'model' => 'sonar-pro'
                    ]
                );

                $insight = $this->generateInsight->execute($data);
                if ($insight) {
                    $generatedInsightId = $insight->id;
                    $summaryText = $insight->executive_summary['overview'] ?? 'Check attached analysis.';
                    $systemContext .= "\n[System Note]: A detailed insight for {$ticker} was just generated. Summary: {$summaryText}";
                }
            } catch (Exception $e) {
                // Log error but continue with streaming
            }
        } elseif ($ticker && str_contains(mb_strtolower($content), 'price')) {
            $toolCalls[] = ['name' => 'get_quote', 'arguments' => ['ticker' => $ticker]];
            $tickerModel = $this->getStockPrice($ticker);
            if ($tickerModel) {
                $price = number_format((float)$tickerModel->current_price, 2);
                $systemContext .= "\n[System Note]: Current market price for {$ticker} is \${$price}.";
            }
        }

        return $systemContext;
    }

    /**
     * Get the conversation history for context.
     * Ensures messages alternate between user and assistant as required by Perplexity.
     * The pattern after SystemMessage must be: User → Assistant → User → Assistant...
     */
    private function getConversationHistory(Conversation $conversation, string $excludeMessageId): array
    {
        $messages = $conversation->messages()
            ->where('id', '!=', $excludeMessageId)
            ->whereIn('role', ['user', 'assistant']) // Only include user/assistant, not system
            ->latest()
            ->take(10) // Get more to allow for filtering
            ->get()
            ->reverse()
            ->map(fn($msg) => ['role' => $msg->role, 'content' => $msg->content])
            ->values()
            ->toArray();

        if (empty($messages)) {
            return [];
        }

        // Ensure alternating pattern: merge consecutive same-role messages
        $alternating = [];
        foreach ($messages as $msg) {
            $lastIndex = count($alternating) - 1;
            if ($lastIndex >= 0 && $alternating[$lastIndex]['role'] === $msg['role']) {
                // Merge with previous message of same role
                $alternating[$lastIndex]['content'] .= "\n\n" . $msg['content'];
            } else {
                $alternating[] = $msg;
            }
        }

        // After SystemMessage, first message MUST be User
        // If history starts with assistant, remove it
        if (!empty($alternating) && $alternating[0]['role'] === 'assistant') {
            array_shift($alternating);
        }

        // Ensure the last message is from assistant (so we can add new user message after)
        // If history ends with user, remove it (we'll add the current user message)
        if (!empty($alternating) && $alternating[count($alternating) - 1]['role'] === 'user') {
            array_pop($alternating);
        }

        // Take only the last 6 messages after processing
        return array_slice($alternating, -6);
    }

    /**
     * Determine if we should generate an insight for this query.
     */
    private function shouldGenerateInsight(string $content, ?string $ticker): bool
    {
        if (!$ticker) {
            return false;
        }

        $keywords = ['analyze', 'insight', 'forecast', 'prediction', 'deep dive', 'fundamental', 'technical'];
        foreach ($keywords as $keyword) {
            if (str_contains(mb_strtolower($content), $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the current stock price from the database.
     */
    private function getStockPrice(string $symbol): ?Ticker
    {
        return Ticker::where('symbol', Str::upper($symbol))->first();
    }
}
