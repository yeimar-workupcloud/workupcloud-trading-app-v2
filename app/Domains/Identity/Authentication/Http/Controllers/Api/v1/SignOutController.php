<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Http\Controllers\Api\v1;

use App\Domains\Identity\Authentication\Docs\SignOutDoc;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

final class SignOutController extends Controller
{
    use FormatsApiResponses, SignOutDoc;

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): \Illuminate\Http\JsonResponse
    {
        $request?->user()->currentAccessToken()?->delete();

        return $this->successResponse(null, 'Signed out successfully', 204);
    }
}
