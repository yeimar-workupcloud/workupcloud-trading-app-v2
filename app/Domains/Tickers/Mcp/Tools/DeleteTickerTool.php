<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\DeleteTickerAction;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class DeleteTickerTool extends Tool
{
    protected string $name = 'delete-ticker';

    protected string $description = 'Delete a ticker from the database.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol to delete.')->required(),
            'confirm' => $schema->boolean()->description('Must be true to confirm deletion.')->required(),
        ];
    }

    public function handle(Request $request, DeleteTickerAction $action): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));
        $confirm = $request->boolean('confirm');

        if (! $confirm) {
            return Response::error("You must confirm deletion by setting 'confirm' to true.");
        }

        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found.");
        }

        $action->execute($ticker);

        return Response::text("Ticker {$symbol} deleted successfully.");
    }
}
