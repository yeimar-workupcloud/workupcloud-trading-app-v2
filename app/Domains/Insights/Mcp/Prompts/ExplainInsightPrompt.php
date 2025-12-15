<?php

namespace App\Domains\Insights\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

class ExplainInsightPrompt extends Prompt
{
    protected string $name = 'explain-insight';

    protected string $description = 'Explain a complex market insight in simple terms.';

    public function arguments(): array
    {
        return [
            new Argument('insight_id', 'The ID of the insight to explain.', true),
        ];
    }

    public function handle(Request $request): array
    {
        $id = $request->string('insight_id');

        return [
            Response::text("Please explain the insight with ID {$id} in simple terms suitable for a beginner investor."),
        ];
    }
}
