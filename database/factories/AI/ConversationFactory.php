<?php

namespace Database\Factories\AI;

use App\Models\AI\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Conversation> */
class ConversationFactory extends Factory
{
    protected $model = Conversation::class;

    public function definition(): array
    {
        return [
            'title' => fake()->word(),
            'assistant' => fake()->word(),
            'user_id' => User::factory(),
        ];
    }
}
