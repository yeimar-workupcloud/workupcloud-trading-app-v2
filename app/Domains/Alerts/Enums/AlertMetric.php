<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Enums;

enum AlertMetric: string
{
    case PRICE = 'PRICE';
    case VOLUME = 'VOLUME';
    case CHANGE_PERCENT = 'CHANGE_PERCENT';
    case RSI = 'RSI'; // Future proofing example

    public function label(): string
    {
        return match ($this) {
            self::PRICE => 'Price',
            self::VOLUME => 'Volume',
            self::CHANGE_PERCENT => 'Change %',
            self::RSI => 'RSI',
        };
    }
}
