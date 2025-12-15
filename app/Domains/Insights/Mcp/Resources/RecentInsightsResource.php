<?php

namespace App\Domains\Insights\Mcp\Resources;

use App\Domains\Insights\Models\Insight;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class RecentInsightsResource extends Resource
{
    protected string $uri = 'insights://recent';

    protected string $name = 'recent-insights';

    protected string $description = 'List of recent AI-generated insights.';

    public function handle(Request $request): Response|ResponseFactory
    {
        $insights = Insight::latest()->limit(5)->get();

        return Response::structured($insights->map(fn ($i) => [
            'id' => $i->id,
            'title' => $i->title,
            'summary' => $i->summary,
            'type' => $i->type,
            'created_at' => $i->created_at->toIso8601String(),
        ])->toArray());
    }
}
