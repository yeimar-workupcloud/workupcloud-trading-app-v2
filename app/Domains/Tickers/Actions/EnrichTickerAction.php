<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Tickers\Models\Ticker;
use App\Services\Integrations\AlphaVantage\Data\AlphaVantageCompanyProfileData;
use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;
use App\Services\Integrations\AlphaVantage\Facades\AVSdk;
use App\Services\Integrations\Finnhub\Data\FinnhubCompanyProfileData;
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use App\Services\Integrations\Wikipedia\Exceptions\WikipediaApiException;
use App\Services\Integrations\Wikipedia\Facades\Wikipedia;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final class EnrichTickerAction
{
    public function execute(Ticker $ticker): void
    {
        $updateData = [];

        // Fetch company overview from Alpha Vantage
        try {
            $overview = AVSdk::stock($ticker->symbol)->getCompanyProfile();

            if ($overview instanceof AlphaVantageCompanyProfileData) {
                $this->mapAlphaVantageOverview($ticker, $overview, $updateData);
            }
        } catch (AlphaVantageApiException|ConnectionException $e) {
            Log::warning('Failed to fetch company overview from Alpha Vantage', [
                'symbol' => $ticker->symbol,
                'error' => $e->getMessage(),
            ]);
        }

        // Fetch company profile from Finnhub
        try {
            $profile = Finnhub::stock($ticker->symbol)->getCompanyProfile();

            if ($profile instanceof FinnhubCompanyProfileData) {
                $this->mapFinnhubProfile($ticker, $profile, $updateData);
            }
        } catch (FinnhubApiException|ConnectionException $e) {
            Log::warning('Failed to fetch company profile from Finnhub', [
                'symbol' => $ticker->symbol,
                'error' => $e->getMessage(),
            ]);
        }

        // Fetch Wikipedia summary
        if (empty($updateData['description']) && empty($ticker->description)) {
            try {
                $companyName = $updateData['name'] ?? $ticker->name ?? $ticker->symbol;
                $wikipediaSummary = Wikipedia::search($companyName)->getSummary();

                if ($wikipediaSummary) {
                    $updateData['description'] = Str::limit($wikipediaSummary, 1000);
                }
            } catch (WikipediaApiException $e) {
                Log::warning('Failed to fetch Wikipedia summary', [
                    'symbol' => $ticker->symbol,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (! empty($updateData)) {
            $ticker->update($updateData);
        }
    }

    private function mapAlphaVantageOverview(Ticker $ticker, AlphaVantageCompanyProfileData $overview, array &$updateData): void
    {
        if (! empty($overview->name) && empty($ticker->name)) {
            $updateData['name'] = $overview->name;
        }
        if (! empty($overview->description)) {
            $updateData['description'] = $overview->description;
        }
        if (! empty($overview->sector)) {
            $updateData['sector'] = $overview->sector;
        }
        if (! empty($overview->industry)) {
            $updateData['industry'] = $overview->industry;
        }
        if (! empty($overview->ceo)) {
            $updateData['ceo'] = $overview->ceo;
        }
        if (! empty($overview->website)) {
            $updateData['website'] = $overview->website;
        }
        if (! empty($overview->address) || ! empty($overview->city) || ! empty($overview->state) || ! empty($overview->country)) {
            $parts = array_filter([$overview->address, $overview->city, $overview->state, $overview->country]);
            $updateData['headquarters'] = ! empty($parts) ? implode(', ', $parts) : null;
        }

        if (! empty($overview->full_time_employees)) {
            $updateData['employees'] = (int) $overview->full_time_employees;
        }
        if (! empty($overview->founded) && preg_match('/^(\d{4})/', $overview->founded, $matches)) {
            $updateData['founded'] = (int) $matches[1];
        }
        if (! empty($overview->market_capitalization)) {
            $updateData['market_cap'] = (float) $overview->market_capitalization;
        }
        if (! empty($overview->pe_ratio)) {
            $updateData['pe_ratio'] = (float) $overview->pe_ratio;
        }
        if (! empty($overview->dividend_yield)) {
            $updateData['dividend_yield'] = (float) $overview->dividend_yield;
        }
        if (! empty($overview->beta)) {
            $updateData['beta'] = (float) $overview->beta;
        }
    }

    private function mapFinnhubProfile(Ticker $ticker, FinnhubCompanyProfileData $profile, array &$updateData): void
    {
        $defaults = [
            'name' => $profile->name,
            'logo' => $profile->logo,
            'exchange' => $profile->exchange,
            'website' => $profile->weburl,
            'sector' => $profile->finnhub_industry,
            'industry' => $profile->finnhub_industry,
            'headquarters' => $profile->country,
        ];

        foreach ($defaults as $key => $value) {
            if (empty($updateData[$key]) && empty($ticker->$key) && ! empty($value)) {
                $updateData[$key] = $value;
            }
        }

        if (empty($updateData['founded']) && empty($ticker->founded) && ! empty($profile->ipo)) {
            if (preg_match('/^(\d{4})/', $profile->ipo, $matches)) {
                $updateData['founded'] = (int) $matches[1];
            }
        }

        if (empty($updateData['market_cap']) && empty($ticker->market_cap) && ! empty($profile->market_capitalization)) {
            $updateData['market_cap'] = (float) $profile->market_capitalization;
        }
    }
}
