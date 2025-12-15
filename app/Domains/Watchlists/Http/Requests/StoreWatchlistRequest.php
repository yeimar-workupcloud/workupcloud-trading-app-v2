<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Requests;

use App\Domains\Watchlists\Data\CreateWatchlistData;
use Illuminate\Foundation\Http\FormRequest;

final class StoreWatchlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:watchlists,name,NULL,id,user_id,'.$this->user()->id],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'is_default' => ['sometimes', 'boolean'],
        ];
    }

    public function toData(): CreateWatchlistData
    {
        return new CreateWatchlistData(
            name: $this->validated('name'),
            description: $this->validated('description'),
            is_default: $this->validated('is_default', false),
        );
    }
}
