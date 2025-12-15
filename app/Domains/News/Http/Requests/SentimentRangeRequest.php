<?php

declare(strict_types=1);

namespace App\Domains\News\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class SentimentRangeRequest extends FormRequest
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
            'min' => ['required', 'numeric', 'min:-1', 'max:1'],
            'max' => ['required', 'numeric', 'min:-1', 'max:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:100'],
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
            'min.required' => 'The min field is required.',
            'min.numeric' => 'The min must be a number.',
            'min.min' => 'The min must be at least -1.',
            'min.max' => 'The min may not be greater than 1.',
            'max.required' => 'The max field is required.',
            'max.numeric' => 'The max must be a number.',
            'max.min' => 'The max must be at least -1.',
            'max.max' => 'The max may not be greater than 1.',
            'limit.integer' => 'The limit must be an integer.',
            'limit.min' => 'The limit must be at least 1.',
            'limit.max' => 'The limit may not be greater than 100.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($this->has('min') && $this->has('max')) {
                $min = (float) $this->input('min');
                $max = (float) $this->input('max');

                if ($min > $max) {
                    $validator->errors()->add('min', 'The min value must be less than or equal to max value.');
                }
            }
        });
    }
}
