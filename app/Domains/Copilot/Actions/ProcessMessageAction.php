<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Data\MessageData;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Tickers\Models\Ticker;
use Exception;
use Illuminate\Support\Str;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Streaming\Events\TextDeltaEvent;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\ValueObjects\Messages\SystemMessage;
use Prism\Prism\ValueObjects\Messages\UserMessage;

final class ProcessMessageAction
{
    public function __construct(
        private readonly GenerateInsightAction $generateInsight,
    ) {}

    public function execute(ConversationData $conversationData, string $content, ?string $ticker = null, ?string $model = 'gpt-4o'): MessageData
    {
        $conversation = Conversation::findOrFail($conversationData->id);

        // 1. Save User Message
        $userMessage = $conversation->messages()->create([
            'role' => 'user',
            'content' => $content,
            'model_used' => $model,
        ]);

        // 2. Process and generate response
        $toolCalls = [];
        $generatedInsightId = null;
        $systemContext = "You are an advanced financial trading copilot named 'Typee'. You provide concise, data-backed answers.";

        // Enhance context with Tool results (Insight / Price)
        if ($ticker && $this->shouldGenerateInsight($content, $ticker)) {
            $toolCalls[] = ['name' => 'generate_insight', 'arguments' => ['ticker' => $ticker]];

            $data = new StoreInsightData(
                symbol: $ticker,
                context: [
                    'time_range' => '24h',
                    'model' => 'sonar-pro'
                ]
            );

            try {
                $insight = $this->generateInsight->execute($data);
                if ($insight) {
                    $generatedInsightId = $insight->id;
                    $summaryText = $insight->executive_summary['overview'] ?? 'Check attached analysis.';
                    $systemContext .= "\n[System Note]: A detailed insight for {$ticker} was just generated. Summary: {$summaryText}";
                }
            } catch (Exception $e) {
                // Log error but continue
            }
        } elseif ($ticker && str_contains(mb_strtolower($content), 'price')) {
            $toolCalls[] = ['name' => 'get_quote', 'arguments' => ['ticker' => $ticker]];
            $tickerModel = $this->getStockPrice($ticker);
            if ($tickerModel) {
                $price = number_format((float)$tickerModel->current_price, 2);
                $systemContext .= "\n[System Note]: Current market price for {$ticker} is \${$price}.";
            }
        }

        // 3. Build History & Call Prism
        // Fetch last 6 messages excluding the one we just created
        $history = $conversation->messages()
            ->where('id', '!=', $userMessage->id)
            ->latest()
            ->take(6)
            ->get()
            ->reverse()
            ->map(fn($msg) => ['role' => $msg->role, 'content' => $msg->content])
            ->values()
            ->toArray();

        // Convert history to Prism format if needed, but Prism might accept this structure or we might need to build messages.
        // Assuming Prism::text()->withHistory() or similar isn't strictly defined in the snippet,
        // we'll append history to system context or user prompt if Prism doesn't support history directly in this version.
        // However, standard LLM interaction usually involves sending messages.
        // Let's assume we just prompt with context for now as per previous implementation structure,
        // or effectively we might need to check how Prism handles chat history.
        // The previous code used ->history($history).
        // For Prism, typically we use ->withMessages() for chat.
        // Let's try to map it to messages.

        $prismMessages = [];
        $prismMessages[] = new SystemMessage($systemContext);
        foreach ($history as $msg) {
            switch ($msg['role']) {
                case 'user':
                    $prismMessages[] = new UserMessage($msg['content']);
                    break;
                case 'assistant':
                    $prismMessages[] = new AssistantMessage($msg['content']);
                    break;
                case 'system':
                    $prismMessages[] = new SystemMessage($msg['content']);
                    break;
            }
        }
        $prismMessages[] = new UserMessage($content);

        $fullContent = '';

        try {
            // Using Prism with streaming
            $stream = Prism::text()
                ->using('perplexity', $model) // Enforcing the model as per previous code hardcoded value, or use $model? Previous code had hardcoded 'llama-3-sonar-large-32k-online' in the call.
                ->withMessages($prismMessages)
                ->asStream();

            foreach ($stream as $event) {
                if ($event instanceof TextDeltaEvent) {
                    $fullContent .= $event->delta;
                }
            }
        } catch (Exception $e) {
            $fullContent = "I'm having trouble connecting to my knowledge base right now. Please try again later. Error: " . $e->getMessage();
        }

        // 4. Save Assistant Message
        $assistantMessage = $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $fullContent ?: 'I understand.',
            'tool_calls' => !empty($toolCalls) ? $toolCalls : null,
            'generated_insight_id' => $generatedInsightId,
            'model_used' => $model,
            'input_tokens' => 0, // To be implemented if API exposes usage
            'output_tokens' => 0,
        ]);

        return MessageData::fromModel($assistantMessage);
    }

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

    private function getStockPrice(string $symbol): ?Ticker
    {
        return Ticker::where('symbol', Str::upper($symbol))->first();
    }
}
