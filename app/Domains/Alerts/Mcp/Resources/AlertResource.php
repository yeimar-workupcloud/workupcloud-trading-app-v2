<?php

namespace App\Domains\Alerts\Mcp\Resources;

use App\Domains\Alerts\Models\Alert;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class AlertResource extends Resource
{
    protected string $uri = 'trading://alerts';

    protected string $name = 'my-alerts';

    protected string $description = 'The current user\'s active alerts.';

    /**
     * Handle the resource request.
     * @throws \JsonException
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        $user = $request->user();

        if (!$user) {
            return Response::error('User not authenticated.');
        }

        $alerts = Alert::where('user_id', $user->id)
            ->with('ticker')
            ->limit(100)
            ->get();

        return Response::structured($alerts->map(fn($a) => [
            'id' => $a->id,
            'symbol' => $a->ticker?->symbol,
            'condition' => $a->condition,
            'notification_type' => $a->notification_type,
            'status' => $a->status,
            'last_triggered' => $a->last_triggered,
            'created_at' => $a->created_at,
        ])->toArray());
    }
}
