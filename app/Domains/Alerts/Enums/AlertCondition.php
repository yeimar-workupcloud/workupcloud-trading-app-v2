<?php

declare(strict_types=1);

namespace App\Enums;

enum AlertCondition: string
{
    case PRICE_ABOVE = 'price_above';
    case PRICE_BELOW = 'price_below';
    case PERCENT_CHANGE_UP = 'percent_change_up';
    case PERCENT_CHANGE_DOWN = 'percent_change_down';

    public function label(): string
    {
        return match ($this) {
            self::PRICE_ABOVE => 'Price Above',
            self::PRICE_BELOW => 'Price Below',
            self::PERCENT_CHANGE_UP => 'Percent Change Up',
            self::PERCENT_CHANGE_DOWN => 'Percent Change Down',
        };
    }
}
