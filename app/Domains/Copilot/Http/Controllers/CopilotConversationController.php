<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Controllers;

use App\Domains\Copilot\Actions\DeleteConversationAction;
use App\Domains\Copilot\Actions\ListConversationsAction;
use App\Domains\Copilot\Http\Resources\ConversationResource;
use App\Domains\Copilot\Http\Resources\MessageResource;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\QueryBuilder;

final class CopilotConversationController extends Controller
{
    use FormatsApiResponses;

    public function index(Request $request, ListConversationsAction $action): AnonymousResourceCollection
    {
        $conversations = $action->execute($request->user());

        return ConversationResource::collection($conversations);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $conversation = QueryBuilder::for(Conversation::class)
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->with('messages')
            ->firstOrFail();

        return response()->json([
            'conversation' => new ConversationResource($conversation),
            'messages' => MessageResource::collection($conversation->messages),
        ]);
    }

    public function destroy(Request $request, string $id, DeleteConversationAction $action): Response
    {
        $conversation = Conversation::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $action->execute($conversation);

        return response()->noContent();
    }
}
