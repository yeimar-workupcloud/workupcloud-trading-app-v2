<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreCopilotMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:5000'],
            'ticker' => ['nullable', 'string', 'max:10'],
            'conversation_id' => ['nullable', 'uuid', 'exists:copilot_conversations,id'],
            'model' => ['nullable', 'string', 'in:sonar,sonar-pro,sonar-reasoning,sonar-reasoning-pro,sonar-deep-research'],
        ];
    }
}
