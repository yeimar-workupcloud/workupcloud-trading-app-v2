<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\Builders;

use App\Services\Integrations\CSchwab\DTOs\SchwabExpirationChainData; // Add this use statement
use App\Services\Integrations\CSchwab\DTOs\SchwabOptionChainData; // Add this use statement
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;

/**
 * Builder for Option Chains and Option Expiration Chain endpoints.
 * This handles GET /chains and GET /expirationchain.
 */
final class OptionChainBuilder
{
    // Define common option contract types for developer guidance
    public const CONTRACT_TYPE_CALL = 'CALL';

    public const CONTRACT_TYPE_PUT = 'PUT';

    public const CONTRACT_TYPE_ALL = 'ALL';

    public function __construct(
        private readonly PendingRequest $request
    ) {}

    /**
     * Gets the full option chain for an optionable symbol.
     * Maps to GET /chains endpoint.
     *
     * * @param string $symbol Underlying asset symbol (e.g., 'SPY').
     * @param  string  $contractType  Filter by contract type (CALL, PUT, ALL).
     * @param  array  $additionalParams  Additional query parameters (e.g., strike, range, strategy).
     *
     * @throws CSchwabApiException|ConnectionException
     */
    public function getChain(
        string $symbol,
        string $contractType = self::CONTRACT_TYPE_ALL,
        array $additionalParams = []
    ): SchwabOptionChainData {
        $params = array_merge(
            $additionalParams,
            [
                'symbol' => mb_strtoupper($symbol),
                'contractType' => mb_strtoupper($contractType),
            ]
        );

        $responseData = $this->executeRequest('/chains', $params);

        return SchwabOptionChainData::fromArray($responseData);
    }

    /**
     * Gets the expiration chain (list of expiration dates) for an optionable symbol.
     * Maps to GET /expirationchain endpoint.
     *
     * * @param string $symbol Underlying asset symbol.
     *
     * @throws CSchwabApiException
     * @throws ConnectionException
     */
    public function getExpirationChain(string $symbol): SchwabExpirationChainData
    {
        $params = ['symbol' => mb_strtoupper($symbol)];

        $responseData = $this->executeRequest('/expirationchain', $params);

        return SchwabExpirationChainData::fromArray($responseData);
    }

    /**
     * Executes the GET request and handles API errors.
     *
     * @throws CSchwabApiException|ConnectionException
     */
    private function executeRequest(string $endpoint, array $params): array
    {
        $response = $this->request->get($endpoint, $params);
        $data = $response->json();

        // Check for specific error objects in the response body (as defined in Schwab Swagger)
        if (isset($data['errors'])) {
            $errorDetail = $data['errors'][0]['detail'] ?? 'Unknown API error.';
            throw CSchwabApiException::fromApiError($errorDetail);
        }

        return $data;
    }
}
