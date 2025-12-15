<?php

declare(strict_types=1);

namespace App\Domains\Shared\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class QueryPaginateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page.number' => ['integer', 'min:1'],
            'page.size' => ['integer', 'min:1', 'max:100'],
        ];
    }
}
