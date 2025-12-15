<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

enum AssetSubType: string
{
    case ETF = 'ETF';
    case COE = 'COE';
    case OEF = 'OEF';
}
