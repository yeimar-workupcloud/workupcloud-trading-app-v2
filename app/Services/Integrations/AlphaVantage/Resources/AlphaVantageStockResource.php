<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage\Resources;

use App\Services\Integrations\AlphaVantage\Data\AlphaVantageCompanyProfileData; // Add this use statement
use App\Services\Integrations\AlphaVantage\Data\AlphaVantageQuoteData; // Add this use statement
use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class AlphaVantageStockResource
{
    public function __construct(
        private readonly string $symbol,
        private readonly string $apiKey,
        private readonly string $baseUrl
    ) {}

    /**
     * Get company overview (profile)
     */
    public function getCompanyProfile(): AlphaVantageCompanyProfileData
    {
        try {
            $response = Http::get($this->baseUrl, [
                'function' => 'OVERVIEW',
                'symbol' => $this->symbol,
                'apikey' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Alpha Vantage returns an error message or note in the body sometimes
                if (isset($data['Error Message'])) {
                    throw new AlphaVantageApiException($data['Error Message']);
                }

                if (isset($data['Note'])) {
                    // Rate limit hit or similar
                    throw new AlphaVantageApiException($data['Note']);
                }

                return AlphaVantageCompanyProfileData::fromArray($data);
            }

            throw new AlphaVantageApiException('Failed to fetch company profile: '.$response->status());
        } catch (AlphaVantageApiException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('AlphaVantage API Error (Overview): '.$e->getMessage());
            throw new AlphaVantageApiException('An unexpected error occurred while fetching company profile.');
        }
    }

    /**
     * Get real-time quote
     */
    public function getQuote(): AlphaVantageQuoteData
    {
        try {
            $response = Http::get($this->baseUrl, [
                'function' => 'GLOBAL_QUOTE',
                'symbol' => $this->symbol,
                'apikey' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['Global Quote'])) {
                    return AlphaVantageQuoteData::fromArray($data['Global Quote']);
                }

                if (isset($data['Error Message'])) {
                    throw new AlphaVantageApiException($data['Error Message']);
                }

                if (isset($data['Note'])) {
                    throw new AlphaVantageApiException($data['Note']);
                }

                throw new AlphaVantageApiException('No Global Quote data found in response.');
            }

            throw new AlphaVantageApiException('Failed to fetch quote: '.$response->status());
        } catch (AlphaVantageApiException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('AlphaVantage API Error (Quote): '.$e->getMessage());
            throw new AlphaVantageApiException('An unexpected error occurred while fetching quote.');
        }
    }
}
