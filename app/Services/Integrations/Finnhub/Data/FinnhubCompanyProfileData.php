<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Data;

final readonly class FinnhubCompanyProfileData
{
    public function __construct(
        public string $country,
        public string $currency,
        public string $exchange,
        public string $finnhub_industry,
        public string $ipo,
        public string $logo,
        public float $market_capitalization,
        public string $name,
        public string $phone,
        public float $share_outstanding,
        public string $weburl,
        public string $ticker,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            country: $data['country'],
            currency: $data['currency'],
            exchange: $data['exchange'],
            finnhub_industry: $data['finnhubIndustry'],
            ipo: $data['ipo'],
            logo: $data['logo'],
            market_capitalization: $data['marketCapitalization'],
            name: $data['name'],
            phone: $data['phone'],
            share_outstanding: $data['shareOutstanding'],
            weburl: $data['weburl'],
            ticker: $data['ticker'],
        );
    }

    public function toArray(): array
    {
        return [
            'country' => $this->country,
            'currency' => $this->currency,
            'exchange' => $this->exchange,
            'finnhub_industry' => $this->finnhub_industry,
            'ipo' => $this->ipo,
            'logo' => $this->logo,
            'market_capitalization' => $this->market_capitalization,
            'name' => $this->name,
            'phone' => $this->phone,
            'share_outstanding' => $this->share_outstanding,
            'weburl' => $this->weburl,
            'ticker' => $this->ticker,
        ];
    }
}
