<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Enums;

enum AgentType: string
{
    // Core Agent Types
    case MARKET_RESEARCHER = 'market_researcher';
    case STRATEGY_TRADER = 'strategy_trader';
    case RISK_GUARDIAN = 'risk_guardian';

    // Trading Strategy Types
    case SCALPER = 'scalper';
    case SWING = 'swing';
    case TREND = 'trend';
    case MEAN_REVERSION = 'mean_reversion';
    case MOMENTUM = 'momentum';
    case ARBITRAGE = 'arbitrage';
    case CUSTOM = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::MARKET_RESEARCHER => 'Market Researcher',
            self::STRATEGY_TRADER => 'Strategy Trader',
            self::RISK_GUARDIAN => 'Risk Guardian',
            self::SCALPER => 'Scalper',
            self::SWING => 'Swing Trader',
            self::TREND => 'Trend Follower',
            self::MEAN_REVERSION => 'Mean Reversion',
            self::MOMENTUM => 'Momentum Trader',
            self::ARBITRAGE => 'Arbitrage',
            self::CUSTOM => 'Custom Strategy',
        };
    }

    /**
     * Get all strategy trading types.
     *
     * @return array<AgentType>
     */
    public static function strategyTypes(): array
    {
        return [
            self::SCALPER,
            self::SWING,
            self::TREND,
            self::MEAN_REVERSION,
            self::MOMENTUM,
            self::ARBITRAGE,
            self::CUSTOM,
        ];
    }

    /**
     * Get all core agent types.
     *
     * @return array<AgentType>
     */
    public static function coreTypes(): array
    {
        return [
            self::MARKET_RESEARCHER,
            self::STRATEGY_TRADER,
            self::RISK_GUARDIAN,
        ];
    }

    /**
     * Check if this is a strategy trading type.
     */
    public function isStrategy(): bool
    {
        return in_array($this, self::strategyTypes(), true);
    }

    /**
     * Check if this is a trading agent (core strategy trader or specific strategy).
     */
    public function isTrading(): bool
    {
        return $this === self::STRATEGY_TRADER || $this->isStrategy();
    }
}
