<?php

namespace Database\Factories;

use App\Domains\Copilot\Models\Conversation;
use App\Domains\Copilot\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Copilot\Models\Message>
 */
class CopilotMessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'copilot_conversation_id' => Conversation::factory(),
            'role' => 'user',
            'content' => $this->faker->sentence(),
            'model_used' => 'gpt-4o',
            'input_tokens' => 10,
            'output_tokens' => 10,
        ];
    }
}
