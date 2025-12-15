<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Controllers;

use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

final class CopilotCapabilityController extends Controller
{
    use FormatsApiResponses;

    public function __invoke(): JsonResponse
    {
        return response()->json([
            'object' => 'copilot.capabilities',
            'models' => ['gpt-4o', 'claude-3.5-sonnet'],
            'features' => [
                'streaming' => true,
                'tool_calling' => true,
                'image_analysis' => false,
            ],
            'tools' => [
                [
                    'name' => 'generate_insight',
                    'description' => 'Generates a technical and fundamental analysis for a ticker.',
                ],
                [
                    'name' => 'get_quote',
                    'description' => 'Fetches real-time price for a stock.',
                ],
            ],
            '_links' => [
                'self' => url('/api/v1/copilot/capabilities'),
                'chat' => url('/api/v1/copilot/messages'),
            ],
        ]);
    }
}
