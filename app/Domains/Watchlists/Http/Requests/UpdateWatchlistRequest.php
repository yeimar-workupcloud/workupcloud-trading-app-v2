<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Requests;

use App\Domains\Watchlists\Data\UpdateWatchlistData;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateWatchlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string', 'max:1000'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }

    public function toData(): UpdateWatchlistData
    {
        return new UpdateWatchlistData(
            name: $this->validated('name'),
            description: $this->validated('description'),
            is_default: $this->validated('is_default'),
        );
    }
}
