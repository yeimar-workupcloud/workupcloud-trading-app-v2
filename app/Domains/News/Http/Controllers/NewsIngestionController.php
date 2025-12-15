<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Controllers;

use App\Domains\News\Actions\ImportNewsBatchAction;
use App\Domains\News\Data\IngestNewsData;
use App\Domains\News\Http\Requests\IngestNewsRequest;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

final class NewsIngestionController extends Controller
{
    use FormatsApiResponses;

    /**
     * Ingest a batch of news from external microservice.
     */
    public function __invoke(
        IngestNewsRequest $request,
        ImportNewsBatchAction $action
    ): JsonResponse {
        $data = IngestNewsData::fromRequest($request->validated());

        $stats = $action->execute($data);

        // 3. Return Response
        return $this->successResponse(
            $stats,
            'News batch processed successfully.'
        );
    }
}
