<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ExecuteCopilotCommandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'command' => ['required', 'string', 'in:deep_analysis,summarize_portfolio,market_scan'],
            'ticker' => ['nullable', 'string'],
            'parameters' => ['nullable', 'array'],
        ];
    }
}
