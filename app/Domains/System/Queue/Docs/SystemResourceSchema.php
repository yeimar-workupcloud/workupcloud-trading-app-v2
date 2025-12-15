<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Docs;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'JobBatchResource',
    title: 'Job Batch Resource',
    description: 'Job batch resource representation',
    properties: [
        new OA\Property(property: 'id', type: 'string', example: 'batch-123'),
        new OA\Property(property: 'name', type: 'string', example: 'News Import Batch'),
        new OA\Property(property: 'total_jobs', type: 'integer', example: 100),
        new OA\Property(property: 'pending_jobs', type: 'integer', example: 25),
        new OA\Property(property: 'processed_jobs', type: 'integer', example: 70),
        new OA\Property(property: 'failed_jobs', type: 'integer', example: 5),
        new OA\Property(property: 'progress', type: 'integer', example: 75),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2024-12-03T10:00:00Z'),
        new OA\Property(property: 'finished_at', type: 'string', format: 'date-time', nullable: true, example: null),
    ],
    type: 'object'
)]
final class JobBatchResourceSchema {}

#[OA\Schema(
    schema: 'FailedJobResource',
    title: 'Failed Job Resource',
    description: 'Failed job resource representation',
    properties: [
        new OA\Property(property: 'id', type: 'string', example: 'failed-job-456'),
        new OA\Property(property: 'queue', type: 'string', example: 'default'),
        new OA\Property(property: 'payload', type: 'string', example: 'Job payload data'),
        new OA\Property(property: 'exception', type: 'string', example: 'Exception message'),
        new OA\Property(property: 'failed_at', type: 'string', format: 'date-time', example: '2024-12-03T10:00:00Z'),
    ],
    type: 'object'
)]
final class FailedJobResourceSchema {}

#[OA\Schema(
    schema: 'SystemResourceSchema',
    title: 'System Resource Schema',
    description: 'Schema definitions for System domain resources'
)]
final class SystemResourceSchema
{
    // This class serves as a container for the schema definitions above
}
