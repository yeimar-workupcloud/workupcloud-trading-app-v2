<?php

declare(strict_types=1);

namespace App\Domains\Insights\Docs;

use App\Domains\Insights\Actions\DeleteInsightAction;
use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Actions\ListInsightsAction;
use App\Domains\Insights\Actions\UpdateInsightAction;
use App\Domains\Insights\Http\Requests\IndexInsightsRequest;
use App\Domains\Insights\Http\Requests\StoreInsightRequest;
use App\Domains\Insights\Http\Requests\UpdateInsightRequest;
use App\Domains\Insights\Models\Insight;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use App\Domains\Copilot\Data\OutputAgentResultData;

#[OA\Schema(
    schema: 'OutputAgentResultData',
    title: 'OutputAgentResultData',
    description: 'Data Transfer Object for agent execution output',
    properties: [
        new OA\Property(property: 'agent_id', type: 'string', format: 'uuid', example: '019b2171-a80f-708d-beea-d92209701153'),
        new OA\Property(property: 'agent_name', type: 'string', example: 'Market Researcher Agent'),
        new OA\Property(property: 'status', type: 'string', enum: ['success', 'failed', 'queued'], example: 'queued'),
        new OA\Property(property: 'data', type: 'object', description: 'The structured output data from the agent'),
        new OA\Property(property: 'meta', type: 'object', description: 'Additional metadata like token usage'),
        new OA\Property(property: 'error', type: 'string', nullable: true, example: null),
        new OA\Property(property: 'execution_time_ms', type: 'integer', nullable: true, example: 1200),
        new OA\Property(property: 'timestamp', type: 'string', format: 'date-time', example: '2025-12-15T10:00:00Z'),
    ],
    type: 'object'
)]

trait InsightsControllerDoc
{
    #[OA\Get(
        path: '/api/v1/insights',
        summary: 'List insights',
        description: 'Retrieve a paginated list of insights',
        security: [['bearerAuth' => []]],
        tags: ['Insights'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                description: 'Page number for pagination',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, default: 1)
            ),
            new OA\Parameter(
                name: 'per_page',
                description: 'Number of items per page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 100, default: 15)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Insights retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Insights retrieved successfully'),
                        'data' => new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/InsightResource')
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function index(IndexInsightsRequest $request, ListInsightsAction $action): JsonResponse;

    #[OA\Post(
        path: '/tickers/{ticker}/insights',
        summary: 'Generate a new insight for a specific ticker',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/StoreInsightRequest')
        ),
        tags: ['Insights'],
        parameters: [
            new OA\Parameter(name: 'ticker', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'AAPL')),
        ],
        responses: [
            new OA\Response(
                response: 202,
                description: 'Insight generation initiated and queued. Status updates will be sent via events.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', ref: '#/components/schemas/OutputAgentResultData'),
                        new OA\Property(property: 'message', type: 'string', example: 'Insight generation initiated.'),
                        new OA\Property(property: 'status_code', type: 'integer', example: 202),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 400, description: 'Invalid input'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 404, description: 'Ticker or Market Researcher agent not found'),
        ]
    )]
    abstract public function store(StoreInsightRequest $request, GenerateInsightAction $action): JsonResponse;

    #[OA\Get(
        path: '/api/v1/insights/{insight}',
        summary: 'Get insight',
        description: 'Retrieve a specific insight by ID',
        security: [['bearerAuth' => []]],
        tags: ['Insights'],
        parameters: [
            new OA\Parameter(
                name: 'insight',
                description: 'Insight ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Insight retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/InsightResource')
            ),
        ]
    )]
    abstract public function show(Insight $insight): JsonResponse;

    #[OA\Put(
        path: '/api/v1/insights/{insight}',
        summary: 'Update insight',
        description: 'Update an existing insight',
        security: [['bearerAuth' => []]],
        tags: ['Insights'],
        parameters: [
            new OA\Parameter(
                name: 'insight',
                description: 'Insight ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    'title' => new OA\Property(property: 'title', type: 'string', example: 'Updated Market Analysis'),
                    'content' => new OA\Property(property: 'content', type: 'string', example: 'Updated analysis content'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Insight updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Insight updated successfully'),
                        'data' => new OA\Property(property: 'data', ref: '#/components/schemas/InsightResource'),
                    ]
                )
            ),
        ]
    )]
    abstract public function update(UpdateInsightRequest $request, Insight $insight, UpdateInsightAction $action): JsonResponse;

    #[OA\Delete(
        path: '/api/v1/insights/{insight}',
        summary: 'Delete insight',
        description: 'Delete an existing insight',
        security: [['bearerAuth' => []]],
        tags: ['Insights'],
        parameters: [
            new OA\Parameter(
                name: 'insight',
                description: 'Insight ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Insight deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Insight deleted successfully'),
                    ]
                )
            ),
        ]
    )]
    abstract public function destroy(Insight $insight, DeleteInsightAction $action): JsonResponse;
}
