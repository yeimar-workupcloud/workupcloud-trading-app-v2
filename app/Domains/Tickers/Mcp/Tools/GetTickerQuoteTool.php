<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\UpdateTickerQuoteAction;
use App\Domains\Tickers\Http\Resources\TickerResource;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class GetTickerQuoteTool extends Tool
{
    /**
     * The tool's name.
     */
    protected string $name = 'get-ticker-quote';

    /**
     * The tool's description.
     */
    protected string $description = 'Get the real-time stock price and quote information for a given symbol.';

    /**
     * Define the tool's input schema.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()
                ->description('The stock ticker symbol (e.g. AAPL, TSLA).')
                ->required(),
        ];
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request, UpdateTickerQuoteAction $action): Response|ResponseFactory
    {
        $validated = $request->validate([
            'symbol' => 'required|string|alpha_num|max:10',
        ]);

        $symbol = strtoupper($validated['symbol']);

        // Find or create the ticker model
        $ticker = Ticker::firstOrCreate(['symbol' => $symbol]);

        // Execute action to get fresh data
        $tickerData = $action->execute($ticker, $request->user());

        // Use the DTO with the Resource for structured output with HATEOAS
        return Response::structured(
            (new TickerResource($tickerData))->resolve()
        );
    }
}
