<?php

declare(strict_types=1);

namespace App\Domains\Shared\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

trait FormatsApiResponses
{
    protected function successResponse(mixed $data, string $message = 'OK', int $code = 200): JsonResponse
    {
        if ($data instanceof LengthAwarePaginator) {
            $pagination = $this->getPaginationData($data);

            return response()->json([
                'data' => $data->items(),
                'links' => $pagination['links'],
                'meta' => $pagination['meta'],
            ], $code);
        }

        if ($data instanceof ResourceCollection) {
            $response = $data->response()->setStatusCode($code);
            $responseData = $response->getData(true);

            // Wrap in success/message structure if not already present
            if (! isset($responseData['success'])) {
                $formattedData = [
                    'success' => true,
                    'message' => $message,
                    'data' => $responseData['data'] ?? $responseData,
                ];

                // Override pagination if underlying resource is a paginator
                if ($data->resource instanceof LengthAwarePaginator) {
                    $pagination = $this->getPaginationData($data->resource);
                    $formattedData['meta'] = $pagination['meta'];
                    $formattedData['links'] = $pagination['links'];
                } else {
                    // Fallback to existing meta/links if available
                    if (isset($responseData['meta'])) {
                        $formattedData['meta'] = $responseData['meta'];
                    }
                    if (isset($responseData['links'])) {
                        $formattedData['links'] = $responseData['links'];
                    }
                }

                $response->setData($formattedData);
            }

            return $response;
        }

        // For 204 No Content, return empty response
        if ($code === 204 || $data === null) {
            return response()->json(null, 204);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function errorResponse(int $status, string $code, string $title, string $detail, array $details = []): JsonResponse
    {
        return response()->json([
            'error' => [
                'status' => $status,
                'code' => $code,
                'title' => $title,
                'detail' => $detail,
                'details' => $details,
                'docs_url' => "https://api.workupcloud.com/docs/errors#{$code}",
            ],
            '_links' => [
                'home' => ['href' => url('/api/v1'), 'method' => 'GET'],
            ],
        ], $status);
    }

    /**
     * Build JSON:API compatible pagination data.
     */
    private function getPaginationData(LengthAwarePaginator $paginator): array
    {
        $pageSize = request('page.size', $paginator->perPage());
        $currentPage = $paginator->currentPage();

        $buildUrl = function ($page) use ($pageSize) {
            if ($page === null) {
                return null;
            }

            return request()->url() . '?page[number]=' . $page . '&page[size]=' . $pageSize;
        };

        return [
            'links' => [
                'first' => $buildUrl(1),
                'last' => $buildUrl($paginator->lastPage()),
                'prev' => $paginator->onFirstPage() ? null : $buildUrl($currentPage - 1),
                'next' => $currentPage < $paginator->lastPage() ? $buildUrl($currentPage + 1) : null,
            ],
            'meta' => [
                'current_page' => $currentPage,
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'per_page' => (int) $pageSize,
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ];
    }
}
