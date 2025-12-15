<?php

declare(strict_types=1);

namespace App\Domains\Insights\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateInsightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
            'type' => ['sometimes', 'string', 'in:technical,fundamental,sentiment'],
        ];
    }

    public function toData(): \App\Domains\Insights\Data\UpdateInsightData
    {
        return new \App\Domains\Insights\Data\UpdateInsightData(
            title: $this->input('title'),
            body: $this->input('content'),
            type: $this->input('type'),
        );
    }
}
