<?php

namespace App\Domains\Alerts\Mcp\Tools;

use App\Domains\Alerts\Actions\DeleteAlertAction;
use App\Domains\Alerts\Models\Alert;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class DeletePriceAlertTool extends Tool
{
    protected string $name = 'delete-price-alert';

    protected string $description = 'Delete a price alert by ID or for a symbol.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'alert_id' => $schema->string()->description('The specific alert UUID to delete (preferred).'),
            'symbol' => $schema->string()->description('If alert_id not provided, delete all alerts for this symbol.'),
            'confirm' => $schema->boolean()->description('Must be true to confirm deletion.')->required(),
        ];
    }

    public function handle(Request $request, DeleteAlertAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        if (! $request->boolean('confirm')) {
            return Response::error('You must confirm deletion.');
        }

        $alertId = $request->string('alert_id');
        $symbol = strtoupper($request->string('symbol'));

        if ($alertId) {
            $alert = Alert::where('user_id', $user->id)->where('id', $alertId)->first();
            if (! $alert) {
                return Response::error("Alert {$alertId} not found.");
            }
            $action->execute($alert);

            return Response::text("Alert {$alertId} deleted.");
        }

        if ($symbol) {
            $alerts = Alert::where('user_id', $user->id)
                ->whereHas('ticker', fn ($q) => $q->where('symbol', $symbol))
                ->get();

            if ($alerts->isEmpty()) {
                return Response::error("No alerts found for {$symbol}.");
            }

            foreach ($alerts as $alert) {
                $action->execute($alert);
            }

            return Response::text("Deleted {$alerts->count()} alerts for {$symbol}.");
        }

        return Response::error('You must provide either alert_id or symbol.');
    }
}
