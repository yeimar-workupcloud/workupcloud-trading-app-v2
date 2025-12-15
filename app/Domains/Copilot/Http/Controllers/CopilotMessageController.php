<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Controllers;

use App\Domains\Copilot\Actions\GetOrCreateConversationAction;
use App\Domains\Copilot\Actions\ProcessMessageAction;
use App\Domains\Copilot\Actions\StreamMessageAction;
use App\Domains\Copilot\Http\Requests\StoreCopilotMessageRequest;
use App\Domains\Copilot\Http\Resources\MessageResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

final class CopilotMessageController extends Controller
{
    public function __invoke(
        StoreCopilotMessageRequest    $request,
        GetOrCreateConversationAction $getConversation,
        ProcessMessageAction          $processMessage,
        StreamMessageAction           $streamMessage
    ): JsonResponse|StreamedResponse {
        $user = $request->user();
        $validated = $request->validated();

        // 1. Resolve Conversation
        $conversation = $getConversation->execute(
            $user,
            $validated['conversation_id'] ?? null,
            $validated['message'] ?? null,
            $validated['ticker'] ?? null,
            'general'
        );

        // 2. Handle Streaming (SSE) - Real-time generation
        if ($request->boolean('stream')) {
            return response()->stream(function () use ($streamMessage, $conversation, $validated) {
                try {
                    // Initial event to confirm connection
                    $this->sendSseEvent('start', ['conversation_id' => $conversation->id]);

                    // Stream the response in real-time
                    $generator = $streamMessage->execute(
                        $conversation,
                        $validated['message'],
                        $validated['ticker'] ?? null,
                        $validated['model'] ?? 'llama-3-sonar-large-32k-online'
                    );

                    $assistantMessage = null;
                    foreach ($generator as $chunk) {
                        if (is_array($chunk)) {
                            $eventType = $chunk['type'] === 'thinking' ? 'thinking' : 'token';
                            $this->sendSseEvent($eventType, ['text' => $chunk['content']]);
                        } else {
                            // Fallback for backward compatibility
                            $this->sendSseEvent('token', ['text' => $chunk]);
                        }
                    }

                    // Get the final message from the generator return value
                    $assistantMessage = $generator->getReturn();

                    // Final event with full message object
                    if ($assistantMessage) {
                        $finalResource = new MessageResource($assistantMessage);
                        $this->sendSseEvent('stop', ['message' => $finalResource]);
                    }
                } catch (Throwable $e) {
                    $this->sendSseEvent('error', ['message' => 'Stream interrupted: ' . $e->getMessage()]);
                }
            }, 200, [
                'Content-Type' => 'text/event-stream',
                'Cache-Control' => 'no-cache',
                'Connection' => 'keep-alive',
                'X-Accel-Buffering' => 'no', // Critical for Nginx
            ]);
        }

        // 3. Non-streaming: Use ProcessMessageAction for standard response
        $assistantMessage = $processMessage->execute(
            $conversation,
            $validated['message'],
            $validated['ticker'] ?? null,
            $validated['model'] ?? 'gpt-4o'
        );

        return response()->json(['data' => new MessageResource($assistantMessage)]);
    }

    /**
     * Helper to format SSE events clearly.
     */
    private function sendSseEvent(string $event, array $data): void
    {
        echo 'event: ' . $event . '
';
        echo 'data: ' . json_encode($data, JSON_THROW_ON_ERROR) . "\n\n";

        if (ob_get_level() > 0) {
            ob_flush();
        }
        flush();
    }
}
