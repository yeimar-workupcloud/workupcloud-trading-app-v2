<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

enum AssetMainType: string
{
    case EQUITY = 'EQUITY';
    case MUTUAL_FUND = 'MUTUAL_FUND';
    case INDEX = 'INDEX';
    case FOREX = 'FOREX';
}
