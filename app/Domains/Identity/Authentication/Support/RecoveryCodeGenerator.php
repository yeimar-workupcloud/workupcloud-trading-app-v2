<?php

namespace App\Domains\Identity\Authentication\Support;

use Random\RandomException;

/**
 * Generates two-factor recovery codes.
 */
final class RecoveryCodeGenerator
{
    /**
     * @return array<int,string>
     *
     * @throws RandomException
     */
    public function generate(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(5)));
        }

        return $codes;
    }
}
