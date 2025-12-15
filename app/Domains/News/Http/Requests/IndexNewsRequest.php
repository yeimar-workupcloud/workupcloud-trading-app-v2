<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class IndexNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page.number' => ['sometimes', 'integer', 'min:1'],
            'page.size' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'filter.source' => ['sometimes', 'string', 'max:255'],
            'filter.sentiment' => ['sometimes', 'string', 'in:positive,negative,neutral'],
            'filter.tickers.symbol' => ['sometimes', 'string', 'max:10'],
            'filter.quick_search' => ['sometimes', 'string', 'max:255'],
            'sort' => ['sometimes', 'string', 'in:published_at,-published_at,created_at,-created_at,title,-title'],
            'include' => ['sometimes', 'string', 'in:tickers'],
        ];
    }
}
