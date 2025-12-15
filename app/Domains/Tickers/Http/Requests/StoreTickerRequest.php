<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

final class StoreTickerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'symbol' => ['required', 'string', 'size:4', 'regex:/^[A-Z]{4}$/'],
            'name' => ['sometimes', 'string', 'max:255'],
            'exchange' => ['sometimes', 'string', 'max:50'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'symbol.required' => 'The symbol is required.',
            'symbol.size' => 'The symbol must be exactly 4 characters.',
            'symbol.regex' => 'The symbol must contain only uppercase letters.',
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'exchange.string' => 'The exchange must be a string.',
            'exchange.max' => 'The exchange may not be greater than 50 characters.',
        ];
    }

    /**
     * Convert the request to CreateTickerData.
     */
    public function toData(): \App\Domains\Tickers\Data\CreateTickerData
    {
        return new \App\Domains\Tickers\Data\CreateTickerData(
            symbol: $this->validated('symbol'),
            name: $this->validated('name', ''),
            exchange: $this->validated('exchange'),
        );
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('symbol') && $this->symbol !== null) {
            $this->merge([
                'symbol' => Str::upper((string) $this->symbol),
            ]);
        }
    }
}
