<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Http\Controllers\Api\v1;

use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Domains\System\Queue\Actions\CancelBatchAction;
use App\Domains\System\Queue\Actions\ListBatchesAction;
use App\Domains\System\Queue\Actions\ListFailedJobsAction;
use App\Domains\System\Queue\Actions\PruneBatchesAction;
use App\Domains\System\Queue\Actions\RetryBatchAction;
use App\Domains\System\Queue\Actions\RetryFailedJobAction;
use App\Domains\System\Queue\Http\Resources\FailedJobResource;
use App\Domains\System\Queue\Http\Resources\JobBatchResource;
use App\Domains\System\Queue\Http\Resources\JobProgressResource;
use App\Domains\System\Queue\Models\FailedJob;
use App\Domains\System\Queue\Models\JobBatch;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class QueueController extends Controller
{
    use FormatsApiResponses;
    // use SystemControllerDoc;

    public function __construct(
        private readonly ListBatchesAction $listBatchesAction,
        private readonly ListFailedJobsAction $listFailedJobsAction,
        private readonly RetryBatchAction $retryBatchAction,
        private readonly CancelBatchAction $cancelBatchAction,
        private readonly RetryFailedJobAction $retryFailedJobAction,
        private readonly PruneBatchesAction $pruneBatchesAction,
    ) {}

    // Batch endpoints
    public function batches(Request $request): JsonResponse
    {
        $batches = $this->listBatchesAction->execute($request);

        return $this->successResponse(
            data: JobBatchResource::collection($batches),
            message: 'Job batches retrieved successfully'
        );
    }

    public function showBatch(string $id): JsonResponse
    {
        $batch = JobBatch::with(['failedJobs', 'progress'])->findOrFail($id);

        return $this->successResponse(
            data: new JobBatchResource($batch),
            message: 'Job batch retrieved successfully'
        );
    }

    public function retryBatch(string $id): JsonResponse
    {
        $success = $this->retryBatchAction->execute($id);

        return $this->successResponse(
            data: ['retried' => $success],
            message: $success ? 'Batch retry initiated successfully' : 'Failed to retry batch'
        );
    }

    public function cancelBatch(string $id): JsonResponse
    {
        $success = $this->cancelBatchAction->execute($id);

        return $this->successResponse(
            data: ['cancelled' => $success],
            message: $success ? 'Batch cancelled successfully' : 'Failed to cancel batch'
        );
    }

    public function streamBatch(string $id): StreamedResponse
    {
        $batch = JobBatch::findOrFail($id);

        return response()->stream(function () use ($batch) {
            while (! $batch->finished()) {
                $batch->refresh();

                $progress = $batch->progress()->latest()->first();

                $data = [
                    'batch' => new JobBatchResource($batch),
                    'progress' => $progress ? new JobProgressResource($progress) : null,
                    'timestamp' => now()->toISOString(),
                ];

                echo 'data: '.json_encode($data)."\n\n";

                if (ob_get_level()) {
                    ob_flush();
                }
                flush();

                if ($batch->finished()) {
                    break;
                }

                sleep(1);
            }

            // Final update
            echo 'data: '. json_encode([
                    'batch' => new JobBatchResource($batch->fresh()),
                    'finished' => true,
                    'timestamp' => now()->toISOString(),
                ], JSON_THROW_ON_ERROR) ."\n\n";

        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    // Failed Jobs endpoints
    public function failedJobs(Request $request): JsonResponse
    {
        $failedJobs = $this->listFailedJobsAction->execute($request);

        return $this->successResponse(
            data: FailedJobResource::collection($failedJobs),
            message: 'Failed jobs retrieved successfully'
        );
    }

    public function showFailedJob(int $id): JsonResponse
    {
        $failedJob = FailedJob::findOrFail($id);

        return $this->successResponse(
            data: new FailedJobResource($failedJob),
            message: 'Failed job retrieved successfully'
        );
    }

    public function retryFailedJob(string $uuid): JsonResponse
    {
        $success = $this->retryFailedJobAction->execute($uuid);

        return $this->successResponse(
            data: ['retried' => $success],
            message: $success ? 'Failed job retry initiated successfully' : 'Failed to retry job'
        );
    }

    public function destroyFailedJob(int $id): JsonResponse
    {
        $failedJob = FailedJob::findOrFail($id);
        $failedJob->delete();

        return $this->successResponse(
            data: null,
            message: 'Failed job deleted successfully'
        );
    }

    // Maintenance endpoints
    public function pruneBatches(Request $request): JsonResponse
    {
        $hours = $request->input('hours', 168); // 7 days default
        $count = $this->pruneBatchesAction->execute($hours);

        return $this->successResponse(
            data: ['pruned_count' => $count],
            message: "Pruned {$count} old batches successfully"
        );
    }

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
    public function failed()
    {
        // TODO: Implement failed() method.
    }
}
