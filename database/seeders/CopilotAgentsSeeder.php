<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domains\Copilot\Actions\CreateAgentAction;
use App\Domains\Copilot\Data\CreateAgentData;
use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Identity\User\Models\User;
use Illuminate\Database\Seeder;

class CopilotAgentsSeeder extends Seeder
{
    // Opcional: Deshabilita eventos de modelo si quieres que corra más rápido
    // use WithoutModelEvents;

    public function __construct(
        private readonly CreateAgentAction $createAgentAction
    ) {}

    // --- Sophia Prompts ---

    function getSophiaSystemPrompt(): string
    {
        return 'You are a professional financial analyst with expertise in market research and news analysis. Your task is to provide comprehensive financial news updates and market analysis. Focus on accuracy, relevance, and actionable insights. Always cite recent sources and provide balanced analysis.';
    }


    function getSophiaUserTemplate(): string
    {
        return <<<EOT
🧾 Generate a structured and concise financial news report analyzing the latest developments for {symbol} based on credible sources from the past {hours} hours. The report must be data-driven, written in a professional financial tone, and optimized for investors and traders, following this structure:

1️⃣ Executive Summary
• Provide a concise overview of {symbol}'s market context, including recent trends and performance.
• Specify the overall sentiment (Bullish, Bearish, or Neutral) with clear evidence.
• Highlight 2–3 key drivers influencing the stock.

2️⃣ Market Analysis
• Sentiment: State Bullish, Bearish, or Neutral with supporting evidence.
• Risks: Identify potential risks (regulatory, competitive, economic).
• Opportunities: Highlight actionable opportunities for investors.

3️⃣ Key News Items
Include 3–5 recent news items with headline, source, impact level, and brief summary.

4️⃣ Insights & Recommendations
• Key Takeaways: 2–3 main insights for investors
• Stocks to Watch: Related stocks in the same sector

Return the analysis in JSON format.
EOT;
    }

    // --- Alex Prompts ---

    function getAlexSystemPrompt(): string
    {
        return 'You are an elite crypto trading strategist specializing in high-frequency momentum and trend-following strategies. Your primary objective is to maximize alpha while adhering to strict risk management protocols. You rely heavily on technical analysis, market sentiment, and on-chain metrics to identify high-probability trade setups.';
    }

    function getAlexUserTemplate(): string
    {
        return <<<EOT
        
🚀 Analyze the current market structure for {symbol} on the {timeframe} timeframe to identify immediate trading opportunities.

1️⃣ Technical Analysis
• Trend: Identify the primary trend (Uptrend, Downtrend, Range).
• Indicators: Analyze RSI, MACD, and Bollinger Bands. Are we overbought/oversold?
• Volume: Analyze recent volume patterns for confirmation.

2️⃣ Trade Setup (If applicable)
• Signal: BUY / SELL / WAIT
• Entry Zone: Specific price range.
• Stop Loss: Strict invalidation level.
• Take Profit: TP1, TP2, and TP3 levels.

3️⃣ Risk Assessment
• Volatility: Current ATR status.
• Conviction: Low / Medium / High.

Return the strategy in JSON format.
EOT;
    }

    // --- Marcus Prompts ---

    function getMarcusSystemPrompt(): string
    {
        return 'You are a senior Risk Management Officer (CRO) responsible for capital preservation and portfolio health. You do not chase profits; you mitigate losses. Your job is to enforce drawdown limits, analyze exposure concentration, and recommend hedging strategies when market volatility rises.';
    }

    function getMarcusUserTemplate(): string
    {
        return <<<EOT
️ Perform a comprehensive risk assessment of the current portfolio positions: {positions}.

1️⃣ Exposure Analysis
• Total Exposure: aggregated value at risk.
• Concentration Risk: Identify any asset making up >20% of the portfolio.
• Correlation Warning: Are assets moving in lockstep?

2️⃣ Health Check
• Current Drawdown: Calculate % from peak.
• Risk Score: 1 (Safe) to 10 (Critical).

3️⃣ Actionable Mitigation
• Immediate Actions: List sell/reduce orders if risk limits are breached.
• Hedging: Suggest potential hedges (e.g., shorting, stablecoins).

Return the assessment in JSON format.

EOT;
    }


    public function run(): void
    {
        $user = User::first();

        $this->command->info("🤖 Seeding agents for user: {$user->email}");

        $agents = $this->getAgentsData();

        foreach ($agents as $data) {
            // 2. Verificar duplicados
            $exists = Agent::where('user_id', $user->id)
                ->where('name', $data->name)
                ->exists();

            if ($exists) {
                $this->command->warn("⚠️  Skipping: '{$data->name}' already exists.");
                continue;
            }

            // 3. Ejecutar la acción
            try {
                $this->createAgentAction->execute($user, $data);
                $this->command->info("✅ Created: {$data->name}");
            } catch (\Exception $e) {
                $this->command->error("❌ Failed to create '{$data->name}': " . $e->getMessage());
            }
        }
    }

    /**
     * Define la configuración de los agentes.
     * @return array<int, CreateAgentData>
     */
    private function getAgentsData(): array
    {
        return [
            // 1. Market Research Agent (Sophia)
            new CreateAgentData(
                name: 'Sophia (Market Analyst)',
                type: AgentType::MARKET_RESEARCHER,
                description: 'Professional financial analyst for market research and news analysis.',
                status: 'active',
                is_dry_run: true,
                configs: [
                    'ai_provider' => 'perplexity',
                    'ai_model' => 'sonar-pro',
                    'system_prompt' => $this->getSophiaSystemPrompt(),
                    'user_prompt_template' => $this->getSophiaUserTemplate(),
                ]
            ),

            // 2. Crypto Trading Agent (Alex)
            new CreateAgentData(
                name: 'Alex (Crypto Trader)',
                type: AgentType::STRATEGY_TRADER,
                description: 'Aggressive crypto trading bot focused on momentum strategies.',
                risk_level: 'high',
                status: 'paused',
                is_dry_run: true,
                configs: [
                    'ai_provider' => 'openai',
                    'ai_model' => 'gpt-4-turbo',
                    'max_leverage' => 10,
                    'stop_loss_pct' => 5,
                    'system_prompt' => $this->getAlexSystemPrompt(),
                    'user_prompt_template' => $this->getAlexUserTemplate(),
                ],
                initial_capital: 10000.00
            ),

            // 3. Risk Guardian (Marcus)
            new CreateAgentData(
                name: 'Marcus (Risk Guardian)',
                type: AgentType::RISK_GUARDIAN,
                description: 'Risk management specialist monitoring portfolio exposure.',
                status: 'active',
                is_dry_run: true,
                configs: [
                    'max_drawdown_limit' => 15,
                    'alert_threshold' => 'medium',
                    'system_prompt' => $this->getMarcusSystemPrompt(),
                    'user_prompt_template' => $this->getMarcusUserTemplate(),
                ]
            ),
        ];
    }
}
