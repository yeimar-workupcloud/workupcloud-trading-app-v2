<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Http\Requests;

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\ValueObjects\AlertCondition;
use App\Domains\Tickers\Models\Ticker;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class StoreAlertRequest extends FormRequest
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
            'ticker_id' => [
                'required',
                'string',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value)) {
                        $fail('The ticker ID must be a string.');

                        return;
                    }

                    // Check if it's a UUID format
                    $isUuid = preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $value);

                    if ($isUuid) {
                        // Validate UUID exists in tickers table
                        if (! Ticker::where('id', $value)->exists()) {
                            $fail('The selected ticker does not exist.');
                        }
                    } else {
                        // Assume it's a symbol, validate it exists
                        $symbol = Str::upper($value);
                        if (! Ticker::where('symbol', $symbol)->exists()) {
                            $fail('The selected ticker symbol does not exist.');
                        }
                    }
                },
            ],
            'watchlist_id' => ['nullable', 'string', 'exists:watchlists,id'],
            'condition' => ['required', 'array'],
            'condition.metric' => ['required', 'string', Rule::enum(AlertMetric::class)],
            'condition.operator' => ['required', 'string', Rule::enum(AlertOperator::class)],
            'condition.value' => ['required', 'numeric'],
            'notification_type' => ['required', 'string', Rule::enum(AlertNotificationType::class)],
            'status' => ['sometimes', 'string', 'in:ACTIVE,INACTIVE,TRIGGERED'],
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
            'ticker_id.required' => 'The ticker ID or symbol is required.',
            'watchlist_id.exists' => 'The selected watchlist does not exist.',
            'condition.required' => 'The condition is required.',
            'condition.array' => 'The condition must be an array with metric, operator, and value.',
            'notification_type.required' => 'The notification type is required.',
            'notification_type.in' => 'The selected notification type is invalid.',
            'status.in' => 'The status must be one of: ACTIVE, INACTIVE, TRIGGERED.',
        ];
    }

    /**
     * Prepare the data for validation and convert symbol to UUID if needed.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('ticker_id') && $this->ticker_id !== null) {
            $tickerId = (string) $this->ticker_id;

            // Check if it's a UUID format
            $isUuid = preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $tickerId);

            if (! $isUuid) {
                // Assume it's a symbol, find the ticker and get its ID
                $symbol = Str::upper($tickerId);
                $ticker = Ticker::where('symbol', $symbol)->first();

                if ($ticker) {
                    $this->merge([
                        'ticker_id' => $ticker->id,
                    ]);
                }
            }
        }
    }

    public function toData(): \App\Domains\Alerts\Data\CreateAlertData
    {
        return new \App\Domains\Alerts\Data\CreateAlertData(
            watchlist_id: $this->input('watchlist_id'),
            ticker_id: $this->input('ticker_id'),
            condition: AlertCondition::fromArray($this->input('condition')),
            notification_type: AlertNotificationType::from($this->input('notification_type')),
        );
    }
}
