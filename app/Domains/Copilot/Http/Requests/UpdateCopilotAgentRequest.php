<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Requests;

use App\Domains\Copilot\Enums\AgentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateCopilotAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Get all AgentType values for validation
        $agentTypes = array_map(
            fn(AgentType $type) => $type->value,
            AgentType::cases()
        );

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'type' => ['sometimes', 'string', Rule::in($agentTypes)],
            'risk_level' => ['sometimes', 'string', Rule::in(['low', 'medium', 'high'])],
            'status' => ['sometimes', 'string', Rule::in(['active', 'paused', 'stopped', 'training'])],
            'is_dry_run' => ['sometimes', 'boolean'],
            'tickers' => ['sometimes', 'array'],
            'tickers.*' => ['string', 'max:10'],
            'strategy' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'initial_capital' => ['sometimes', 'numeric', 'min:100'],
            'configuration' => ['sometimes', 'nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'The selected agent type is invalid.',
            'risk_level.in' => 'The selected risk level must be one of: low, medium, high.',
            'status.in' => 'The selected status must be one of: active, paused, stopped, training.',
        ];
    }
}
