<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\Exceptions;

use Exception;
use Throwable;

final class CSchwabApiException extends Exception
{
    public function __construct(string $message, int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct("CSchwab API Error: {$message}", $code, $previous);
    }

    public static function fromHttpStatus(int $status): self
    {
        return new self("HTTP request failed with status code: {$status}.");
    }

    public static function fromApiError(string $message): self
    {
        return new self($message);
    }

    public static function authRequired(): self
    {
        return new self('Authentication required or token expired.');
    }
}
