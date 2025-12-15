<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage\Data;

final readonly class AlphaVantageCompanyProfileData
{
    public function __construct(
        public string $symbol,
        public string $asset_type,
        public string $name,
        public string $description,
        public string $exchange,
        public string $currency,
        public string $country,
        public string $sector,
        public string $industry,
        public string $address,
        public ?string $fiscal_year_end,
        public ?string $latest_quarter,
        public ?float $market_capitalization,
        public ?float $ebitda,
        public ?float $pe_ratio,
        public ?float $peg_ratio,
        public ?float $book_value,
        public ?string $ceo,
        public ?string $website,
        public ?string $city,
        public ?string $state,
        public ?int $full_time_employees,
        public ?string $founded,
        public ?float $dividend_yield,
        public ?float $beta,
        // Add more fields as needed, making them nullable if they might not always be present
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            symbol: $data['Symbol'],
            asset_type: $data['AssetType'],
            name: $data['Name'],
            description: $data['Description'],
            exchange: $data['Exchange'],
            currency: $data['Currency'],
            country: $data['Country'],
            sector: $data['Sector'],
            industry: $data['Industry'],
            address: $data['Address'],
            fiscal_year_end: $data['FiscalYearEnd'] ?? null,
            latest_quarter: $data['LatestQuarter'] ?? null,
            market_capitalization: isset($data['MarketCapitalization']) && $data['MarketCapitalization'] !== 'None' ? (float) $data['MarketCapitalization'] : null,
            ebitda: isset($data['EBITDA']) && $data['EBITDA'] !== 'None' ? (float) $data['EBITDA'] : null,
            pe_ratio: isset($data['PERatio']) && $data['PERatio'] !== 'None' ? (float) $data['PERatio'] : null,
            peg_ratio: isset($data['PEGRatio']) && $data['PEGRatio'] !== 'None' ? (float) $data['PEGRatio'] : null,
            book_value: isset($data['BookValue']) && $data['BookValue'] !== 'None' ? (float) $data['BookValue'] : null,
            ceo: $data['CEO'] ?? null,
            website: $data['OfficialSite'] ?? $data['Website'] ?? null,
            city: $data['City'] ?? null,
            state: $data['State'] ?? null,
            full_time_employees: isset($data['FullTimeEmployees']) && $data['FullTimeEmployees'] !== 'None' ? (int) $data['FullTimeEmployees'] : null,
            founded: $data['Founded'] ?? null,
            dividend_yield: isset($data['DividendYield']) && $data['DividendYield'] !== 'None' ? (float) $data['DividendYield'] : null,
            beta: isset($data['Beta']) && $data['Beta'] !== 'None' ? (float) $data['Beta'] : null,
        );
    }

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'asset_type' => $this->asset_type,
            'name' => $this->name,
            'description' => $this->description,
            'exchange' => $this->exchange,
            'currency' => $this->currency,
            'country' => $this->country,
            'sector' => $this->sector,
            'industry' => $this->industry,
            'address' => $this->address,
            'fiscal_year_end' => $this->fiscal_year_end,
            'latest_quarter' => $this->latest_quarter,
            'market_capitalization' => $this->market_capitalization,
            'ebitda' => $this->ebitda,
            'pe_ratio' => $this->pe_ratio,
            'peg_ratio' => $this->peg_ratio,
            'book_value' => $this->book_value,
            'ceo' => $this->ceo,
            'website' => $this->website,
            'city' => $this->city,
            'state' => $this->state,
            'full_time_employees' => $this->full_time_employees,
            'founded' => $this->founded,
            'dividend_yield' => $this->dividend_yield,
            'beta' => $this->beta,
        ];
    }
}
