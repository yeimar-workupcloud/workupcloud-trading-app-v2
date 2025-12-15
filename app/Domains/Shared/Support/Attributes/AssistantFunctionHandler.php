<?php

declare(strict_types=1);

namespace App\Domains\Shared\Support\Attributes;

use Attribute;

/**
 * Atributo para marcar clases que manejan llamadas a funciones internas del assistant.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class AssistantFunctionHandler
{
    /**
     * @param  string  $name  El nombre exacto de la función que el LLM usará.
     */
    public function __construct(public string $name) {}
}
