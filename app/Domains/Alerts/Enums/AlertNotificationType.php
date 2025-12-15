<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Enums;

/**
 * Define los tipos de notificación disponibles para una alerta.
 */
enum AlertNotificationType: string
{
    case EMAIL = 'EMAIL';
    case PUSH = 'PUSH';
    case SMS = 'SMS';

    /**
     * Obtiene una etiqueta legible para el tipo de notificación.
     */
    public function label(): string
    {
        return match ($this) {
            self::EMAIL => 'EMAIL',
            self::PUSH => 'PUSH',
            self::SMS => 'SMS',
        };
    }
}
