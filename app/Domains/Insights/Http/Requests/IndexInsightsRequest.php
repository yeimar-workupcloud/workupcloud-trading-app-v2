<?php

declare(strict_types=1);

namespace App\Domains\Insights\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class IndexInsightsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'symbol' => ['sometimes', 'string'],
            'type' => ['sometimes', 'string'],
        ];
    }
}
