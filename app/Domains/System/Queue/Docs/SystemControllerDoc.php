<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Docs;

use OpenApi\Attributes as OA;

trait SystemControllerDoc
{
    #[OA\Get(
        path: '/api/v1/system/queue/batches',
        summary: 'List job batches',
        description: 'Retrieve a list of job batches',
        security: [['bearerAuth' => []]],
        tags: ['System'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Job batches retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'data' => new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/JobBatchResource')
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function batches();

    #[OA\Get(
        path: '/api/v1/system/queue/failed',
        summary: 'List failed jobs',
        description: 'Retrieve a list of failed jobs',
        security: [['bearerAuth' => []]],
        tags: ['System'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Failed jobs retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'data' => new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/FailedJobResource')
                        ),
                    ]
                )
            ),
        ]
    )]
    abstract public function failed();

    #[OA\Post(
        path: '/api/v1/system/queue/batches/{batch}/retry',
        summary: 'Retry job batch',
        description: 'Retry a failed job batch',
        security: [['bearerAuth' => []]],
        tags: ['System'],
        parameters: [
            new OA\Parameter(
                name: 'batch',
                description: 'Batch ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Batch retry initiated successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Batch retry initiated successfully'),
                    ]
                )
            ),
        ]
    )]
    abstract public function retryBatch($batch);

    #[OA\Delete(
        path: '/api/v1/system/queue/batches/{batch}',
        summary: 'Cancel job batch',
        description: 'Cancel a job batch',
        security: [['bearerAuth' => []]],
        tags: ['System'],
        parameters: [
            new OA\Parameter(
                name: 'batch',
                description: 'Batch ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Batch cancelled successfully',
                content: new OA\JsonContent(
                    properties: [
                        'success' => new OA\Property(property: 'success', type: 'boolean', example: true),
                        'message' => new OA\Property(property: 'message', type: 'string', example: 'Batch cancelled successfully'),
                    ]
                )
            ),
        ]
    )]
    abstract public function cancelBatch($batch);
}
