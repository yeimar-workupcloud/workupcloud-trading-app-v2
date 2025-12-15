<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Contracts;

interface AgentPayloadRules
{
    /**
     * Get the validation rules that apply to the request.
     */
    public static function rules(): array;
}
