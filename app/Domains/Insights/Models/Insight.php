<?php

declare(strict_types=1);

namespace App\Domains\Insights\Models;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Traits\AppliesFullTextSearch;
use Database\Factories\InsightFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

final class Insight extends Model
{
    use AppliesFullTextSearch, HasFactory, HasUuids, SoftDeletes;

    protected $table = 'ticker_insights';

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'sentiment',
        'is_pinned',
        'published_at',
        'symbol',
        'executive_summary',
        'market_analysis',
        'news_items',
        'insights_recommendations',
        'citations',
        'search_results',
        'raw_response',
        'status',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'published_at' => 'datetime',
        'executive_summary' => 'array',
        'market_analysis' => 'array',
        'news_items' => 'array',
        'insights_recommendations' => 'array',
        'citations' => 'array',
        'search_results' => 'array',
    ];

    public function getSummaryAttribute(): ?string
    {
        return $this->body ?? $this->executive_summary['overview'] ?? null;
    }

    public static function getLatestForSymbol(string $symbol)
    {
        return self::where('symbol', Str::upper($symbol))
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->first();
    }

    public static function isRecentInsightsAvailable(string $symbol): bool
    {
        return self::where('symbol', Str::upper($symbol))
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subHours(6))
            ->exists();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeQuickSearch(Builder $query, string $term): Builder
    {
        return $query->fullTextSearch($term, ['title', 'body']);
    }

    protected static function newFactory(): InsightFactory
    {
        return InsightFactory::new();
    }
}
