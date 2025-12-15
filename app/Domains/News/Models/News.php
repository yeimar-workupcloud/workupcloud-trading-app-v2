<?php

declare(strict_types=1);

namespace App\Domains\News\Models;

use App\Domains\Shared\Traits\AppliesFullTextSearch;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class News extends Model
{
    use AppliesFullTextSearch, HasFactory, HasUuids;

    protected $table = 'news';

    protected $fillable = [
        'title',
        'summary',
        'content',
        'source',
        'source_url',
        'image_url',
        'published_at',
        'sentiment',
        'external_id',
        'provider_name',
        'source_name',
        'source_domain',
        'author',
        'language',
        'sentiment_score',
        'sentiment_magnitude',
        'relevance_score',
        'category',
        'tags',
        'fetched_at',
        'is_read',
        'is_important',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'fetched_at' => 'datetime',
        'sentiment_score' => 'decimal:4',
        'sentiment_magnitude' => 'decimal:4',
        'relevance_score' => 'integer',
        'tags' => 'array',
        'is_read' => 'boolean',
        'is_important' => 'boolean',
    ];

    public function tickers(): BelongsToMany
    {
        return $this->belongsToMany(Ticker::class, 'news_ticker');
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('title', 'ILIKE', "%{$search}%")
            ->orWhere('summary', 'ILIKE', "%{$search}%");
    }

    #[Scope]
    protected function recent($query, int $days = 7)
    {
        return $query->where('published_at', '>=', now()->subDays($days));
    }

    #[Scope]
    protected function publishedAfter($query, string $date)
    {
        return $query->where('published_at', '>=', $date);
    }

    #[Scope]
    protected function publishedBefore($query, string $date)
    {
        return $query->where('published_at', '<=', $date);
    }

    #[Scope]
    protected function byTicker($query, string $symbol)
    {
        return $query->whereHas('tickers', function ($q) use ($symbol) {
            $q->where('symbol', $symbol);
        });
    }
}
