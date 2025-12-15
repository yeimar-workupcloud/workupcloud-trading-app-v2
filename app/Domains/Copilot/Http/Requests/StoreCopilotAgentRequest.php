<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreCopilotAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'string', Rule::in(['scalper', 'swing', 'trend', 'mean_reversion', 'momentum', 'arbitrage', 'custom'])],
            'risk_level' => ['required', 'string', Rule::in(['low', 'medium', 'high'])],
            'initial_capital' => ['required', 'numeric', 'min:100'],
            'tickers' => ['nullable', 'array'],
            'tickers.*' => ['string', 'max:10'],
            'strategy' => ['nullable', 'string', 'max:5000'], // Maps to strategy_prompt
            'is_dry_run' => ['boolean'],
            'configuration' => ['nullable', 'array'],
        ];
    }


}
