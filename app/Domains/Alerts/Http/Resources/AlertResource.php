<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AlertResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'watchlist_id' => $this->watchlist_id,
            'ticker_id' => $this->ticker_id,
            'condition' => $this->condition,
            'notification_type' => $this->notification_type,
            'status' => $this->status,
            'last_triggered' => $this->last_triggered,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
