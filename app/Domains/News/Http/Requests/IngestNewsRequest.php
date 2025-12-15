<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class IngestNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization handled by Middleware
    }

    public function rules(): array
    {
        return [
            'batch_id' => ['sometimes', 'string', 'uuid'],
            'items' => ['required', 'array', 'min:1', 'max:500'], // Limit batch size for safety
            'items.*.title' => ['required', 'string', 'max:500'],
            'items.*.url' => ['required', 'url', 'max:1000'],
            'items.*.source' => ['required', 'string', 'max:100'],
            'items.*.published_at' => ['required', 'date'],
            'items.*.tickers' => ['present', 'array'],
            'items.*.tickers.*' => ['string', 'max:10'],
            'items.*.summary' => ['nullable', 'string'],
            'items.*.author' => ['nullable', 'string', 'max:255'],
            'items.*.image_url' => ['nullable', 'url', 'max:1000'],
            'items.*.sentiment_score' => ['nullable', 'numeric', 'between:-1,1'],
        ];
    }
}
