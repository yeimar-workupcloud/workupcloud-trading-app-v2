<?php

namespace App\Domains\News\Mcp\Tools;

use App\Domains\News\Actions\GetGeneralNewsAction;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class GetMarketNewsTool extends Tool
{
    protected string $name = 'get-market-news';

    protected string $description = 'Get general market news from major sources.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'limit' => $schema->integer()->description('Number of news items to return (default 10).')->default(10),
        ];
    }

    public function handle(Request $request, GetGeneralNewsAction $action): Response|ResponseFactory
    {
        $limit = $request->integer('limit', 10);
        $news = $action->execute($limit);

        return Response::structured($news->map(fn ($item) => [
            'title' => $item->title,
            'url' => $item->url,
            'source' => $item->source,
            'published_at' => $item->published_at,
            'sentiment' => $item->sentiment_label,
        ])->toArray());
    }
}
