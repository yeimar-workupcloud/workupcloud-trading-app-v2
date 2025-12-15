<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class TickersRequest extends FormRequest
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
            'symbols' => ['required', 'array', 'min:1', 'max:5'],
            'symbols.*' => ['required', 'string', 'max:10'],
            'days' => ['sometimes', 'integer', 'min:1', 'max:30'],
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
            'symbols.required' => 'The symbols field is required.',
            'symbols.array' => 'The symbols must be an array.',
            'symbols.min' => 'At least one symbol is required.',
            'symbols.max' => 'You may not specify more than 5 symbols.',
            'symbols.*.required' => 'Each symbol is required.',
            'symbols.*.string' => 'Each symbol must be a string.',
            'symbols.*.max' => 'Each symbol may not be greater than 10 characters.',
            'days.integer' => 'The days must be an integer.',
            'days.min' => 'The days must be at least 1.',
            'days.max' => 'The days may not be greater than 30.',
        ];
    }
}
