<?php

namespace App\Domains\Identity\User\Traits;

trait HasCSchwabOauth2
{
    /**
     * Check if the user has a valid Schwab connection.
     */
    public function hasSchwabConnection(): bool
    {
        return ! empty($this->schwab_access_token) &&
            ! empty($this->schwab_refresh_token) &&
            ($this->schwab_token_expires_at === null || $this->schwab_token_expires_at->isFuture());
    }

    /**
     * Get the decrypted Schwab access token.
     */
    public function getSchwabAccessToken(): ?string
    {
        return $this->schwab_access_token ? decrypt($this->schwab_access_token) : null;
    }

    /**
     * Get the decrypted Schwab refresh token.
     */
    public function getSchwabRefreshToken(): ?string
    {
        return $this->schwab_refresh_token ? decrypt($this->schwab_refresh_token) : null;
    }
}
