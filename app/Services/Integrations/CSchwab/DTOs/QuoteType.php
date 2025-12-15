<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

enum QuoteType: string
{
    case NBBO = 'NBBO';
}
