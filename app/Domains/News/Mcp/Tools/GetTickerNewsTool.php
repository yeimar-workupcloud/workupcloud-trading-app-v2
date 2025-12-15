<?php

namespace App\Domains\News\Mcp\Tools;

use App\Domains\News\Actions\GetNewsForTickerAction;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class GetTickerNewsTool extends Tool
{
    protected string $name = 'get-ticker-news';

    protected string $description = 'Get recent news headlines for a specific stock ticker.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'limit' => $schema->integer()->description('Number of news items to return (default 5).')->default(5),
        ];
    }

    public function handle(Request $request, GetNewsForTickerAction $action): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));
        $limit = $request->integer('limit', 5);

        $news = $action->execute($symbol, 7, $limit);

        return Response::structured($news->map(fn ($item) => [
            'title' => $item->title,
            'url' => $item->url,
            'source' => $item->source,
            'published_at' => $item->published_at,
            'summary' => $item->summary,
        ])->toArray());
    }
}
