<?php

namespace App\Domains\Insights\Http\Requests;

use App\Domains\Insights\Data\StoreInsightData;
use Illuminate\Foundation\Http\FormRequest;

final class StoreInsightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'symbol' => ['required', 'string', 'max:10'],
            'context' => ['sometimes', 'array'],
            'context.*' => ['string'],
        ];
    }

    public function messages(): array
    {
        return [
            'context.array' => 'The news sources must be an array of strings',
        ];
    }

    public function toData(): StoreInsightData
    {
        return new StoreInsightData(
            symbol: $this->validated('symbol'),
            status: 'processing',
            context: $this->validated('context', []),
        );
    }

    protected function prepareForValidation(): void
    {
        // Get symbol from route parameter (ticker) if available
        if ($this->route('ticker') && ! $this->has('symbol')) {
            $this->merge([
                'symbol' => $this->route('ticker'),
            ]);
        } elseif ($this->route('symbol') && ! $this->has('symbol')) {
            $this->merge([
                'symbol' => $this->route('symbol'),
            ]);
        }
    }
}
