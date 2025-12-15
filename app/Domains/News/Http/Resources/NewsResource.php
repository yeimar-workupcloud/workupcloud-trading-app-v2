<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Resources;

use App\Domains\Tickers\Http\Resources\TickerResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class NewsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'object' => 'news',
            'title' => $this->title,
            'summary' => $this->summary,
            'content' => $this->content,
            'source' => $this->source,
            'source_url' => $this->source_url,
            'image_url' => $this->image_url,
            'published_at' => $this->published_at,
            'sentiment' => $this->sentiment,
            'sentiment_score' => $this->sentiment_score,
            'relevance_score' => $this->relevance_score,
            'category' => $this->category,
            'tags' => $this->tags,
            'is_important' => $this->is_important,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'tickers' => $this->whenLoaded('tickers', fn () => TickerResource::collection($this->tickers)),
            '_links' => [
                'self' => route('api.v1.news.show', $this->id),
                'original' => $this->source_url,
            ],
        ];
    }
}
