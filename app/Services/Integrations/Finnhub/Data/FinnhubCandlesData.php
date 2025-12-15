<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Data;

use Illuminate\Support\Collection;

final readonly class FinnhubCandlesData
{
    /**
     * @param  Collection<int, FinnhubCandleData>  $candles
     */
    public function __construct(
        public string $status,
        public Collection $candles,
    ) {}

    public static function fromArray(array $data): self
    {
        $candles = new Collection;
        $timestamps = $data['t'] ?? [];
        $closes = $data['c'] ?? [];
        $opens = $data['o'] ?? [];
        $highs = $data['h'] ?? [];
        $lows = $data['l'] ?? [];
        $volumes = $data['v'] ?? [];

        foreach ($timestamps as $i => $ts) {
            // Ensure all corresponding data points exist
            if (isset($closes[$i], $opens[$i], $highs[$i], $lows[$i], $volumes[$i])) {
                $candles->add(new FinnhubCandleData(
                    close: $closes[$i],
                    high: $highs[$i],
                    low: $lows[$i],
                    open: $opens[$i],
                    timestamp: $ts,
                    volume: $volumes[$i],
                ));
            }
        }

        return new self(
            status: $data['s'],
            candles: $candles,
        );
    }

    public function toArray(): array
    {
        // This toArray is a bit more complex as the original structure was parallel arrays
        // For DTO consumption, an array of objects is usually preferred.
        // However, if the exact input format is needed for some reason, this can be adjusted.
        return [
            's' => $this->status,
            'c' => $this->candles->pluck('close')->toArray(),
            'h' => $this->candles->pluck('high')->toArray(),
            'l' => $this->candles->pluck('low')->toArray(),
            'o' => $this->candles->pluck('open')->toArray(),
            't' => $this->candles->pluck('timestamp')->toArray(),
            'v' => $this->candles->pluck('volume')->toArray(),
        ];
    }
}
