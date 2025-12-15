<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\CreateTickerAction;
use App\Domains\Tickers\Data\CreateTickerData;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class CreateTickerTool extends Tool
{
    protected string $name = 'create-ticker';

    protected string $description = 'Manually create a new stock ticker in the database.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'name' => $schema->string()->description('The company name.')->required(),
            'description' => $schema->string()->description('Short description of the company.'),
            'sector' => $schema->string()->description('Sector (e.g. Technology).'),
            'industry' => $schema->string()->description('Industry (e.g. Consumer Electronics).'),
            'exchange' => $schema->string()->description('Exchange (e.g. NASDAQ, NYSE).'),
        ];
    }

    public function handle(Request $request, CreateTickerAction $action): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));

        if (Ticker::where('symbol', $symbol)->exists()) {
            return Response::error("Ticker {$symbol} already exists.");
        }

        $data = new CreateTickerData(
            symbol: $symbol,
            name: $request->string('name'),
            description: $request->string('description'),
            sector: $request->string('sector'),
            industry: $request->string('industry'),
            exchange: $request->string('exchange'),
        );

        $tickerData = $action->execute($data);

        return Response::structured([
            'status' => 'success',
            'message' => "Ticker {$symbol} created successfully.",
            'data' => $tickerData->toArray(),
        ]);
    }
}
