<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Models;

use Database\Factories\CopilotMessageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Message extends Model
{
    /** @use HasFactory<CopilotMessageFactory> */
    use HasFactory;

    use HasUuids;

    protected $table = 'copilot_messages';

    protected $fillable = [
        'copilot_conversation_id',
        'role',
        'content',
        'thinking',
        'generated_insight_id',
        'input_tokens',
        'output_tokens',
        'cache_write_tokens',
        'cache_read_tokens',
        'model_used',
        'finish_reason',
        'tool_calls',
        'tool_results',
        'attachments',
        'citations',
        'response_metadata',
    ];

    protected $casts = [
        'tool_calls' => 'array',
        'tool_results' => 'array',
        'attachments' => 'array',
        'citations' => 'array',
        'response_metadata' => 'array',
        'input_tokens' => 'integer',
        'output_tokens' => 'integer',
        'cache_write_tokens' => 'integer',
        'cache_read_tokens' => 'integer',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'copilot_conversation_id');
    }

    /**
     * Get total tokens consumed (prompt + completion).
     */
    public function getTokensUsageAttribute(): int
    {
        return ($this->input_tokens ?? 0) + ($this->output_tokens ?? 0);
    }

    /**
     * Get total tokens including cache.
     */
    public function getTotalTokensAttribute(): int
    {
        return $this->tokens_usage
            + ($this->cache_write_tokens ?? 0)
            + ($this->cache_read_tokens ?? 0);
    }

    protected static function newFactory(): CopilotMessageFactory
    {
        return CopilotMessageFactory::new();
    }
}
