<?php

declare(strict_types=1);

namespace Tests\Domains\Copilot\Services;

use App\Domains\Copilot\Contracts\AgentExecutorInterface;
use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Executors\AgentExecutorFactory;
use App\Domains\Copilot\Executors\CryptoTradingExecutor;
use App\Domains\Copilot\Executors\MarketResearchExecutor;
use App\Domains\Copilot\Executors\RiskGuardianExecutor;
use Tests\TestCase;

final class AgentExecutorFactoryTest extends TestCase
{
    public function test_it_creates_executors_for_all_agent_types(): void
    {
        foreach (AgentType::cases() as $type) {
            $executor = AgentExecutorFactory::make($type);

            $this->assertInstanceOf(AgentExecutorInterface::class, $executor);

            $expectedClass = match ($type) {
                AgentType::MARKET_RESEARCHER => MarketResearchExecutor::class,
                AgentType::RISK_GUARDIAN => RiskGuardianExecutor::class,
                default => CryptoTradingExecutor::class,
            };

            $this->assertInstanceOf($expectedClass, $executor);
        }
    }
}
