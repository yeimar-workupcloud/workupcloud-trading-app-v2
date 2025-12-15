<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Exceptions;

use Exception;

final class FinnhubApiException extends Exception
{
    public static function fromHttpStatus(int $status): self
    {
        $message = match ($status) {
            401 => 'Unauthorized: Invalid API Key.',
            403 => 'Forbidden: You do not have access to this resource.',
            429 => 'Rate Limit Exceeded: Please try again later.',
            500 => 'Finnhub Server Error.',
            503 => 'Finnhub Service Unavailable.',
            default => "Finnhub API Error: HTTP Status {$status}",
        };

        return new self($message, $status);
    }
}
