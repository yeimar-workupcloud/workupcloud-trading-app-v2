<?php

namespace Database\Factories;

use App\Domains\Copilot\Models\Conversation;
use App\Domains\Identity\User\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Copilot\Models\Conversation>
 */
class CopilotConversationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Conversation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(),
            'context_ticker' => null,
            'metadata' => [],
            'last_activity_at' => now(),
        ];
    }
}
