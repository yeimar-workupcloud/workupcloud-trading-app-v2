<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class AgentLog extends Model
{
    use HasFactory;

    protected $table = 'copilot_agent_logs';

    protected $fillable = [
        'agent_id',
        'payload',
        'result',
        'error',
        'execution_time_ms',
    ];

    protected $casts = [
        'payload' => 'array',
        'result' => 'array',
        'execution_time_ms' => 'integer',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}
