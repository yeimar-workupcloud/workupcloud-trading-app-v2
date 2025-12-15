<?php

namespace App\Domains\Identity\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Prompt;

class UserOnboardingPrompt extends Prompt
{
    protected string $name = 'user-onboarding';

    protected string $description = 'Guide the user through setting up their trading profile.';

    public function handle(Request $request): array
    {
        return [
            Response::text("Welcome to Typee! Let's set up your profile. What is your preferred trading sector (e.g. Tech, Health)?")->asAssistant(),
        ];
    }
}
