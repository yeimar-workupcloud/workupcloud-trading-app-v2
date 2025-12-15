<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Models;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Support\Query\AppliesFullTextSearch;
use Database\Factories\CopilotConversationFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Conversation extends Model
{
    use AppliesFullTextSearch;
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $table = 'copilot_conversations';

    protected $fillable = [
        'user_id',
        'title',
        'context_ticker',
        'metadata',
        'last_activity_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'last_activity_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'copilot_conversation_id')->orderBy('created_at', 'asc');
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('title', 'ILIKE', "%{$search}%");
    }

    protected static function newFactory(): CopilotConversationFactory
    {
        return CopilotConversationFactory::new();
    }
}
