<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Enums;

/**
 * Define los estados posibles para una alerta.
 */
enum AlertStatus: string
{
    case ACTIVE = 'ACTIVE';
    case INACTIVE = 'INACTIVE';
    case TRIGGERED = 'TRIGGERED';

    /**
     * Get the readable tag from key
     */
    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'ACTIVE',
            self::INACTIVE => 'INACTIVE',
            self::TRIGGERED => 'TRIGGERED',
        };
    }
}
