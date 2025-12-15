<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Http\Requests;

use App\Domains\Alerts\Enums\AlertMetric;
use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertOperator;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\ValueObjects\AlertCondition;
use App\Domains\Tickers\Models\Ticker;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

final class UpdateAlertRequest extends FormRequest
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
                'sometimes',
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
            'condition' => ['sometimes', 'array'],
            'condition.metric' => ['sometimes', 'string', Rule::enum(AlertMetric::class)],
            'condition.operator' => ['sometimes', 'string', Rule::enum(AlertOperator::class)],
            'condition.value' => ['sometimes', 'numeric'],
            'notification_type' => ['sometimes', 'string', Rule::enum(AlertNotificationType::class)],
            'status' => ['sometimes', 'string', Rule::enum(AlertStatus::class)],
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
            'ticker_id.exists' => 'The selected ticker does not exist.',
            'watchlist_id.exists' => 'The selected watchlist does not exist.',
            'condition.array' => 'The condition must be an array.',
            'notification_type.in' => 'The selected notification type is invalid.',
            'status.in' => 'The selected status is invalid.',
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

    public function toData(): \App\Domains\Alerts\Data\UpdateAlertData
    {
        return new \App\Domains\Alerts\Data\UpdateAlertData(
            watchlist_id: $this->has('watchlist_id') ? $this->input('watchlist_id') : null,
            ticker_id: $this->has('ticker_id') ? $this->input('ticker_id') : null,
            condition: $this->has('condition') ? AlertCondition::fromArray($this->input('condition')) : null,
            notification_type: $this->has('notification_type') ? AlertNotificationType::from($this->input('notification_type')) : null,
            status: $this->has('status') ? AlertStatus::from($this->input('status')) : null,
        );
    }
}
