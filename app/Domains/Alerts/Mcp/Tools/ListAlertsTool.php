<?php

namespace App\Domains\Alerts\Mcp\Tools;

use App\Domains\Alerts\Models\Alert;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class ListAlertsTool extends Tool
{
    protected string $name = 'list-alerts';

    protected string $description = 'List active price alerts.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('Filter by ticker symbol.'),
            'limit' => $schema->integer()->description('Max results (default 20).')->default(20),
        ];
    }

    public function handle(Request $request): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $query = Alert::where('user_id', $user->id)->with('ticker');

        if ($request->has('symbol')) {
            $symbol = strtoupper($request->string('symbol'));
            $query->whereHas('ticker', fn ($q) => $q->where('symbol', $symbol));
        }

        $alerts = $query->limit($request->integer('limit', 20))->get();

        if ($alerts->isEmpty()) {
            return Response::text('No active price alerts found.');
        }

        return Response::structured($alerts->map(fn ($a) => [
            'id' => $a->id,
            'symbol' => $a->ticker?->symbol,
            'condition' => $a->condition?->toArray(),
            'status' => $a->status,
            'created_at' => $a->created_at->toIso8601String(),
        ])->toArray());
    }
}
