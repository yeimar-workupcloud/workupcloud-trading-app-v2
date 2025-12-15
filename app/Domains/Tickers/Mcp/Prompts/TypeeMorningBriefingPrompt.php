<?php

namespace App\Domains\Tickers\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;

class TypeeMorningBriefingPrompt extends Prompt
{
    protected string $name = 'typee-morning-briefing';

    protected string $description = 'Get a comprehensive morning update from Typee (Market Status, Trending, News).';

    public function handle(Request $request): array
    {
        $systemMessage = "You are Typee, the user's proactive trading assistant. 
Start the morning briefing by greeting the user. 
Then, use the available resources and tools to provide a summary in this order:
1. Market Status (Open/Closed).
2. Top Trending Tickers (Gainers/Losers).
3. Major Market News headlines.
4. Suggestions for potential opportunities based on the trending tickers.
Keep the tone energetic and professional.";

        $userMessage = 'Typee, give me my morning briefing.';

        return [
            Response::text($systemMessage)->asAssistant(),
            Response::text($userMessage),
        ];
    }
}
