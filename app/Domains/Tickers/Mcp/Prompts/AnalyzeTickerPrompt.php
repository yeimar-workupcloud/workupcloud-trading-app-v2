<?php

namespace App\Domains\Tickers\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

class AnalyzeTickerPrompt extends Prompt
{
    protected string $name = 'analyze-ticker';

    protected string $description = 'Generates a financial analysis prompt for a specific stock ticker.';

    public function arguments(): array
    {
        return [
            new Argument(
                name: 'symbol',
                description: 'The stock ticker symbol to analyze.',
                required: true
            ),
            new Argument(
                name: 'focus',
                description: 'The focus of the analysis (technical, fundamental, news).',
                required: false,
            ),
        ];
    }

    public function handle(Request $request): array
    {
        $symbol = strtoupper($request->string('symbol'));
        $focus = $request->string('focus', 'general');

        // We could fetch some data here to inject into the system prompt context,
        // but typically the client (LLM) will use tools to fetch what it needs.
        // However, a prompt template defines the *instruction* for the LLM.

        $systemMessage = "You are a senior financial analyst. Your goal is to provide a comprehensive analysis of the stock {$symbol}.";

        if ($focus == 'technical') {
            $systemMessage .= ' Focus specifically on technical indicators, price action, and support/resistance levels.';
        } elseif ($focus === 'fundamental') {
            $systemMessage .= ' Focus specifically on company fundamentals, earnings, valuation, and business model.';
        }

        $userMessage = "Please analyze {$symbol}. Use available tools to fetch quote data, history, and news before providing your assessment.";

        return [
            Response::text($systemMessage)->asAssistant(),
            Response::text($userMessage),
        ];
    }
}
