<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

enum SecurityStatus: string
{
    case NORMAL = 'Normal';
    case CLOSED = 'Closed';
    case UNKNOWN = 'Unknown';
}
