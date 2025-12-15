<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\UpdateTickerAction;
use App\Domains\Tickers\Data\UpdateTickerData;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class UpdateTickerTool extends Tool
{
    protected string $name = 'update-ticker';

    protected string $description = 'Update details of an existing ticker (e.g., deactivate it).';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'name' => $schema->string()->description('The company name.'),
            'is_active' => $schema->boolean()->description('Whether the ticker is active/tradable.'),
            'description' => $schema->string()->description('Short description of the company.'),
            'sector' => $schema->string()->description('Sector.'),
        ];
    }

    public function handle(Request $request, UpdateTickerAction $action): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));
        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found.");
        }

        $data = new UpdateTickerData(
            name: $request->has('name') ? $request->string('name') : null,
            description: $request->has('description') ? $request->string('description') : null,
            sector: $request->has('sector') ? $request->string('sector') : null,
            is_active: $request->has('is_active') ? $request->boolean('is_active') : null,
        );

        $tickerData = $action->execute($ticker, $data);

        return Response::structured([
            'status' => 'success',
            'message' => "Ticker {$symbol} updated successfully.",
            'changes' => $data->toArray(),
            'data' => $tickerData->toArray(),
        ]);
    }
}
