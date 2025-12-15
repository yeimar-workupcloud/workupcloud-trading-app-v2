<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AddTickerToWatchlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ticker' => ['required', 'string', 'max:10'],
        ];
    }
}
