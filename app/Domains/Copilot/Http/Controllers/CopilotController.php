<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Controllers;

use App\Domains\Copilot\Actions\CreateConversationAction;
use App\Domains\Copilot\Actions\DeleteConversationAction;
use App\Domains\Copilot\Actions\ListConversationsAction;
use App\Domains\Copilot\Actions\ListMessagesAction;
use App\Domains\Copilot\Actions\SendMessageAction;
use App\Domains\Copilot\Actions\StreamMessageAction;
use App\Domains\Copilot\Data\CreateConversationData;
use App\Domains\Copilot\Data\CreateMessageData;
use App\Domains\Copilot\Docs\CopilotControllerDoc;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexConversationsRequest;
use App\Http\Requests\StoreMessageRequest;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class CopilotController extends Controller
{
    use CopilotControllerDoc;
    use FormatsApiResponses;

    public function __construct(
        private readonly ListConversationsAction  $listConversationsAction,
        private readonly CreateConversationAction $createConversationAction,
        private readonly DeleteConversationAction $deleteConversationAction,
        private readonly ListMessagesAction       $listMessagesAction,
        private readonly SendMessageAction        $sendMessageAction,
        private readonly StreamMessageAction      $streamMessageAction,
    )
    {
    }

    public function index(IndexConversationsRequest $request): JsonResponse
    {
        $conversations = $this->listConversationsAction->execute(auth()->user());

        return $this->successResponse(
            data: ConversationResource::collection($conversations),
            message: 'Conversations retrieved successfully'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = CreateConversationData::fromRequest($request);
        $conversation = $this->createConversationAction->execute($data);

        return $this->successResponse(
            data: new ConversationResource($conversation),
            message: 'Conversation created successfully',
            code: 201
        );
    }

    public function show(string $id): JsonResponse
    {
        $conversation = Conversation::with('messages')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return $this->successResponse(
            data: [
                'conversation' => new ConversationResource($conversation),
                'messages' => MessageResource::collection($conversation->messages),
            ],
            message: 'Conversation retrieved successfully'
        );
    }

    public function destroy(string $id): JsonResponse
    {
        $conversation = Conversation::where('user_id', auth()->id())->findOrFail($id);
        $this->deleteConversationAction->execute($conversation);

        return $this->successResponse(
            data: null,
            message: 'Conversation deleted successfully'
        );
    }

    public function message(StoreMessageRequest $request): JsonResponse|StreamedResponse
    {
        $data = CreateMessageData::fromRequest($request);
        $assistantMessage = $this->sendMessageAction->execute($data);

        // Handle streaming response for already-generated message
        if ($request->boolean('stream')) {
            return response()->stream(function () use ($assistantMessage) {
                echo "event: start\n";
                echo 'data: ' . json_encode(['conversation_id' => $assistantMessage->copilot_conversation_id]) . "\n\n";

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();

                // Use streamExisting for already-generated messages
                $generator = $this->streamMessageAction->streamExisting($assistantMessage);
                foreach ($generator as $chunk) {
                    echo "event: token\n";
                    echo 'data: ' . json_encode(['text' => $chunk]) . "\n\n";
                    if (ob_get_level() > 0) {
                        ob_flush();
                    }
                    flush();
                }

                // End of stream
                $finalResource = new MessageResource($assistantMessage);
                echo "event: stop\n";
                echo 'data: ' . json_encode(['message' => $finalResource]) . "\n\n";
            }, 200, [
                'Content-Type' => 'text/event-stream',
                'Cache-Control' => 'no-cache',
                'Connection' => 'keep-alive',
                'X-Accel-Buffering' => 'no',
            ]);
        }

        return $this->successResponse(
            data: new MessageResource($assistantMessage),
            message: 'Message sent successfully',
            code: 201
        );
    }

    public function history(string $conversationId): JsonResponse
    {
        // Verify user owns the conversation
        Conversation::where('id', $conversationId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $messages = $this->listMessagesAction->execute($conversationId);

        return $this->successResponse(
            data: MessageResource::collection($messages),
            message: 'Messages retrieved successfully'
        );
    }
}
