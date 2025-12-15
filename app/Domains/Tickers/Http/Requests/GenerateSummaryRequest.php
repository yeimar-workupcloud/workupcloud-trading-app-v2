<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class GenerateSummaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'time_range' => ['sometimes', 'string', 'in:24h,7d,30d'],
            'model' => ['sometimes', 'string', 'in:sonar,sonar-pro,gpt-4.1,gpt-3.5-turbo'],
            'include_news' => ['sometimes', 'boolean'],
            'max_length' => ['sometimes', 'integer', 'min:50', 'max:2000'],
        ];
    }
}
