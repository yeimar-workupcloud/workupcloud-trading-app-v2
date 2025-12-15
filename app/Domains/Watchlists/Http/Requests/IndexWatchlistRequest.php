<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class IndexWatchlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'array'],
            'page.number' => ['sometimes', 'integer', 'min:1'],
            'page.size' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
