<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Models;

use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Identity\User\Models\User;
use Database\Factories\CopilotAgentFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Agent extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected static function newFactory(): CopilotAgentFactory
    {
        return CopilotAgentFactory::new();
    }

    protected $table = 'copilot_agents';

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'type',
        'risk_level',
        'status',
        'current_status',
        'is_dry_run',
        'strategy_prompt',
        'tickers',
        'state',
        'initial_capital',
        'current_capital',
        'high_water_mark',
        'trades_count',
        'win_rate',
        'sharpe_ratio',
        'max_drawdown',
        'last_trade_at',
        'last_analysis_at',
    ];

    protected $casts = [
        'type' => AgentType::class,
        'state' => 'array',
        'tickers' => 'array',
        'is_dry_run' => 'boolean',
        'initial_capital' => 'decimal:2',
        'current_capital' => 'decimal:2',
        'high_water_mark' => 'decimal:2',
        'trades_count' => 'integer',
        'win_rate' => 'decimal:2',
        'max_drawdown' => 'decimal:2',
        'last_trade_at' => 'datetime',
        'last_analysis_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AgentLog::class);
    }

    public function configurations(): HasMany
    {
        return $this->hasMany(AgentConfiguration::class);
    }

    public function getConfig(string $key, mixed $default = null): mixed
    {
        $config = $this->configurations->firstWhere('key', $key);

        return $config ? $config->value : $default;
    }

    public function setConfig(string $key, mixed $value): void
    {
        $this->configurations()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
