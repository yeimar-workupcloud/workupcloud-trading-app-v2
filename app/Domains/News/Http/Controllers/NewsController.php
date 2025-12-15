<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class NewsController extends Controller
{
    use \App\Domains\Shared\Traits\FormatsApiResponses;

    public function index(Request $request): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'News index not implemented');
    }

    public function store(Request $request): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'News store not implemented');
    }

    public function show(string $id): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'News show not implemented');
    }

    public function general(): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'News general not implemented');
    }

    public function ticker(string $symbol): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'News ticker not implemented');
    }

    public function tickers(): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'News tickers not implemented');
    }
}
