<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Controllers;

use App\Domains\Copilot\Actions\CreateAgentAction;
use App\Domains\Copilot\Actions\DeleteAgentAction;
use App\Domains\Copilot\Actions\ExecuteAgentAction;
use App\Domains\Copilot\Actions\ListAgentsAction;
use App\Domains\Copilot\Actions\ToggleAgentStatusAction;
use App\Domains\Copilot\Actions\UpdateAgentAction;
use App\Domains\Copilot\Data\CreateAgentData;
use App\Domains\Copilot\Data\UpdateAgentData;
use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Http\Requests\ExecuteAgentRequest;
use App\Domains\Copilot\Http\Requests\StoreCopilotAgentRequest;
use App\Domains\Copilot\Http\Requests\UpdateCopilotAgentRequest;
use App\Domains\Copilot\Http\Resources\CopilotAgentResource;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class CopilotAgentController extends Controller
{
    use FormatsApiResponses;

    /**
     * List all trading agents for the authenticated user.
     */
    public function index(Request $request, ListAgentsAction $action): JsonResponse
    {
        $result = $action->execute($request->user());

        return $this->successResponse(
            data: CopilotAgentResource::collection($result),
            message: 'Agents retrieved successfully',
        );
    }

    /**
     * Create a new trading agent.
     */
    public function store(StoreCopilotAgentRequest $request, CreateAgentAction $action): JsonResponse
    {
        $validated = $request->validated();

        $data = new CreateAgentData(
            name: $validated['name'],
            type: AgentType::from($validated['type']),
            description: $validated['description'] ?? null,
            risk_level: $validated['risk_level'],
            is_dry_run: $validated['is_dry_run'] ?? true,
            strategy_prompt: $validated['strategy'] ?? null,
            tickers: $validated['tickers'] ?? [],
            configs: $validated['configuration'] ?? [],
            initial_capital: (float)$validated['initial_capital'],
        );

        $result = $action->execute($request->user(), $data);

        return response()->json(['data' => new CopilotAgentResource($result)], 201);
    }

    /**
     * Get specific agent details.
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $agent = Agent::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json(['data' => new CopilotAgentResource($agent)]);
    }

    /**
     * Update an existing agent.
     */
    public function update(
        UpdateCopilotAgentRequest $request,
        string                    $id,
        UpdateAgentAction         $action
    ): JsonResponse {
        $agent = Agent::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $data = UpdateAgentData::fromRequest($request);
        $result = $action->execute($agent, $data->toArray());

        return response()->json([
            'data' => new CopilotAgentResource($result),
            'message' => 'Agent updated successfully',
        ]);
    }

    /**
     * Toggle agent status (pause/resume).
     */
    public function toggle(Request $request, string $id, ToggleAgentStatusAction $toggleAction): JsonResponse
    {
        $agent = Agent::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $result = $toggleAction->execute($agent);

        return response()->json([
            'message' => "Agent {$result->status} successfully",
            'status' => $result->status,
            '_links' => [
                'self' => url("/api/v1/copilot/agents/{$id}"),
            ],
        ]);
    }

    /**
     * Execute/trigger an agent.
     */
    public function execute(
        ExecuteAgentRequest $request,
        string              $id,
        ExecuteAgentAction  $action
    ): JsonResponse {
        $agent = Agent::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $validated = $request->validated();
        $async = $request->boolean('async', false);

        $result = $action->execute($agent, $validated, $async);

        // If async, return accepted status
        if ($result === null) {
            return response()->json([
                'message' => 'Agent execution dispatched to queue',
                'status' => 'queued',
                'agent_id' => $agent->id,
                '_links' => [
                    'agent' => url("/api/v1/copilot/agents/{$id}"),
                    'logs' => url("/api/v1/copilot/agents/{$id}/logs"),
                ],
            ], 202);
        }

        // Synchronous execution result
        if ($result->status === 'failed') {
            return $this->errorResponse(
                status: 400,
                code: 'AGENT_EXECUTION_ERROR',
                title: 'Agent execution failed',
                detail: $result->error ?? 'Unknown error'
            );
        }

        return $this->successResponse(
            data: $result,
            message: 'Agent executed successfully',
        );
    }

    /**
     * Get agent execution logs.
     */
    public function logs(Request $request, string $id): JsonResponse
    {
        $agent = Agent::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $logs = $agent->logs()
            ->orderByDesc('created_at')
            ->take(50)
            ->get();

        return response()->json([
            'data' => $logs->map(fn($log) => [
                'id' => $log->id,
                'payload' => $log->payload,
                'result' => $log->result,
                'error' => $log->error,
                'execution_time_ms' => $log->execution_time_ms,
                'created_at' => $log->created_at?->toIso8601String(),
            ]),
            'meta' => [
                'total' => $logs->count(),
                'agent_id' => $agent->id,
            ],
            '_links' => [
                'agent' => url("/api/v1/copilot/agents/{$id}"),
            ],
        ]);
    }

    /**
     * Delete an agent (soft delete).
     */
    public function destroy(Request $request, string $id, DeleteAgentAction $deleteAction): Response
    {
        $agent = Agent::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $deleteAction->execute($agent);

        return response()->noContent();
    }
}
