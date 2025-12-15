<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Enums;

enum AlertOperator: string
{
    case GREATER_THAN = 'GT';
    case LESS_THAN = 'LT';
    case GREATER_THAN_OR_EQUAL = 'GTE';
    case LESS_THAN_OR_EQUAL = 'LTE';
    case EQUAL = 'EQ';
    case NOT_EQUAL = 'NEQ';

    public function label(): string
    {
        return match ($this) {
            self::GREATER_THAN => '>',
            self::LESS_THAN => '<',
            self::GREATER_THAN_OR_EQUAL => '>=',
            self::LESS_THAN_OR_EQUAL => '<=',
            self::EQUAL => '=',
            self::NOT_EQUAL => '!=',
        };
    }
}
