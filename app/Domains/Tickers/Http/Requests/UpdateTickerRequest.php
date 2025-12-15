<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateTickerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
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
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'exchange.string' => 'The exchange must be a string.',
            'exchange.max' => 'The exchange may not be greater than 50 characters.',
        ];
    }

    public function toData(): \App\Domains\Tickers\Data\UpdateTickerData
    {
        return new \App\Domains\Tickers\Data\UpdateTickerData(
            symbol: $this->input('symbol'),
            name: $this->input('name'),
            exchange: $this->input('exchange'),
            description: $this->input('description'),
            sector: $this->input('sector'),
            industry: $this->input('industry'),
            is_active: $this->boolean('is_active'),
        );
    }
}
