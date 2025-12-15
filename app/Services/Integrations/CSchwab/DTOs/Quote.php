<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

/**
 * Quote data for a security.
 */
final readonly class Quote
{
    public function __construct(
        public float $lastPrice,
        public float $closePrice,
        public float $netChange,
        public float $netPercentChange,
        public string $securityStatus,
        public ?float $askPrice = null,
        public ?int $askSize = null,
        public ?string $askMICId = null,
        public ?int $askTime = null,
        public ?float $bidPrice = null,
        public ?int $bidSize = null,
        public ?string $bidMICId = null,
        public ?int $bidTime = null,
        public ?float $highPrice = null,
        public ?float $lowPrice = null,
        public ?float $openPrice = null,
        public ?float $mark = null,
        public ?float $markChange = null,
        public ?float $markPercentChange = null,
        public ?int $lastSize = null,
        public ?string $lastMICId = null,
        public ?int $totalVolume = null,
        public ?int $tradeTime = null,
        public ?int $quoteTime = null,
        public ?float $postMarketChange = null,
        public ?float $postMarketPercentChange = null,
        public ?float $week52High = null,
        public ?float $week52Low = null,
        public ?float $nAV = null,
        public ?int $tick = null,
        public ?float $tickAmount = null,
    ) {}

    /**
     * Create Quote from array data.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            lastPrice: (float) $data['lastPrice'],
            closePrice: (float) $data['closePrice'],
            netChange: (float) $data['netChange'],
            netPercentChange: (float) $data['netPercentChange'],
            securityStatus: $data['securityStatus'],
            askPrice: isset($data['askPrice']) ? (float) $data['askPrice'] : null,
            askSize: isset($data['askSize']) ? (int) $data['askSize'] : null,
            askMICId: $data['askMICId'] ?? null,
            askTime: isset($data['askTime']) ? (int) $data['askTime'] : null,
            bidPrice: isset($data['bidPrice']) ? (float) $data['bidPrice'] : null,
            bidSize: isset($data['bidSize']) ? (int) $data['bidSize'] : null,
            bidMICId: $data['bidMICId'] ?? null,
            bidTime: isset($data['bidTime']) ? (int) $data['bidTime'] : null,
            highPrice: isset($data['highPrice']) ? (float) $data['highPrice'] : null,
            lowPrice: isset($data['lowPrice']) ? (float) $data['lowPrice'] : null,
            openPrice: isset($data['openPrice']) ? (float) $data['openPrice'] : null,
            mark: isset($data['mark']) ? (float) $data['mark'] : null,
            markChange: isset($data['markChange']) ? (float) $data['markChange'] : null,
            markPercentChange: isset($data['markPercentChange']) ? (float) $data['markPercentChange'] : null,
            lastSize: isset($data['lastSize']) ? (int) $data['lastSize'] : null,
            lastMICId: $data['lastMICId'] ?? null,
            totalVolume: isset($data['totalVolume']) ? (int) $data['totalVolume'] : null,
            tradeTime: isset($data['tradeTime']) ? (int) $data['tradeTime'] : null,
            quoteTime: isset($data['quoteTime']) ? (int) $data['quoteTime'] : null,
            postMarketChange: isset($data['postMarketChange']) ? (float) $data['postMarketChange'] : null,
            postMarketPercentChange: isset($data['postMarketPercentChange']) ? (float) $data['postMarketPercentChange'] : null,
            week52High: isset($data['52WeekHigh']) ? (float) $data['52WeekHigh'] : null,
            week52Low: isset($data['52WeekLow']) ? (float) $data['52WeekLow'] : null,
            nAV: isset($data['nAV']) ? (float) $data['nAV'] : null,
            tick: isset($data['tick']) ? (int) $data['tick'] : null,
            tickAmount: isset($data['tickAmount']) ? (float) $data['tickAmount'] : null,
        );
    }
}
