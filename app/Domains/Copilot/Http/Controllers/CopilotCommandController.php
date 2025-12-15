<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Controllers;

use App\Domains\Copilot\Actions\ExecuteCommandAction;
use App\Domains\Copilot\Http\Requests\ExecuteCopilotCommandRequest;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

final class CopilotCommandController extends Controller
{
    use FormatsApiResponses;

    /**
     * Execute a structured command (bypass conversational parser for speed).
     */
    public function __invoke(ExecuteCopilotCommandRequest $request, ExecuteCommandAction $executeCommandAction): JsonResponse
    {
        $validated = $request->validated();

        $result = $executeCommandAction->execute(
            user: $request->user(),
            command: $validated['command'],
            ticker: $validated['ticker'] ?? null,
            parameters: $validated['parameters'] ?? []
        );

        if ($result->status === 'failed') {
            return $this->errorResponse(
                status: 400,
                code: 'COMMAND_ERROR',
                title: 'Command execution failed',
                detail: $result->error ?? 'Unknown error'
            );
        }

        return $this->successResponse($result);
    }
}
