<?php

namespace App\Domains\Alerts\Mcp\Tools;

use App\Domains\Alerts\Actions\CreateAlertAction;
use App\Domains\Alerts\Data\CreateAlertData;
use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class CreatePriceAlertTool extends Tool
{
    protected string $name = 'create-price-alert';

    protected string $description = 'Create a new price alert for a stock ticker.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'metric' => $schema->string()->enum(['PRICE', 'VOLUME', 'CHANGE_PERCENT', 'RSI'])->description('The metric to monitor (PRICE, VOLUME, CHANGE_PERCENT, RSI)')->required(),
            'operator' => $schema->string()->enum(['GT', 'LT', 'GTE', 'LTE', 'EQ', 'NEQ'])->description('Comparison operator (GT, LT, GTE, LTE, EQ, NEQ)')->required(),
            'value' => $schema->number()->description('The threshold value to trigger the alert')->required(),
            'notification_type' => $schema->string()->enum(['EMAIL', 'PUSH', 'SMS'])->description('Channel for notification (EMAIL, PUSH, SMS). Default EMAIL.'),
        ];
    }

    public function handle(Request $request, CreateAlertAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $symbol = strtoupper($request->string('symbol'));
        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found. Please sync it first using get-ticker-quote.");
        }

        $notificationType = AlertNotificationType::tryFrom($request->string('notification_type', 'EMAIL')) ?? AlertNotificationType::EMAIL;

        // Construct AlertCondition
        try {
            $condition = new \App\Domains\Alerts\ValueObjects\AlertCondition(
                metric: \App\Domains\Alerts\Enums\AlertMetric::tryFrom($request->string('metric')),
                operator: \App\Domains\Alerts\Enums\AlertOperator::tryFrom($request->string('operator')),
                value: $request->float('value')
            );
        } catch (\InvalidArgumentException $e) {
            return Response::error('Invalid alert condition: '.$e->getMessage());
        }

        $data = new CreateAlertData(
            watchlist_id: null,
            ticker_id: (string) $ticker->id,
            condition: $condition,
            notification_type: $notificationType,
        );

        $alert = $action->execute($data, $user);

        return Response::structured([
            'status' => 'success',
            'alert_id' => $alert->id,
            'message' => "Alert created for {$symbol}: ".json_encode($alert->condition->toArray()),
        ]);
    }
}
