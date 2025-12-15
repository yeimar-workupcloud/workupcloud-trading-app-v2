<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class IndexTickersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Add any validation rules for listing tickers if needed
        ];
    }
}
