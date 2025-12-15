<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

enum OtcMarketTier: string
{
    case OTCID = 'OTCID';
    case PINK_LIMITED = 'Pink Limited';
    case PINK_CURRENT = 'Pink Current';
    case PINK_NO_INFO = 'Pink No Information';
    case OTCQB = 'OTCQB';
    case OTCQX = 'OTCQX';
}
