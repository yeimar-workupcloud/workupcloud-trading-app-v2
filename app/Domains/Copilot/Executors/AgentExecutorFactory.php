<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Executors;

use App\Domains\Copilot\Contracts\AgentExecutorInterface;
use App\Domains\Copilot\Enums\AgentType;

final class AgentExecutorFactory
{
    public static function make(AgentType $type): AgentExecutorInterface
    {
        return match ($type) {
            AgentType::MARKET_RESEARCHER => app(MarketResearchExecutor::class),
            AgentType::STRATEGY_TRADER,
            AgentType::SCALPER,
            AgentType::SWING,
            AgentType::TREND,
            AgentType::MEAN_REVERSION,
            AgentType::MOMENTUM,
            AgentType::ARBITRAGE,
            AgentType::CUSTOM => app(CryptoTradingExecutor::class),
            AgentType::RISK_GUARDIAN => app(RiskGuardianExecutor::class),
        };
    }
}
