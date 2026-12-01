<?php

namespace Database\Factories\AI;

use App\Models\AI\Conversation;
use App\Models\AI\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Message> */
class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        return [
            'role' => 'system',
            'content' => fake()->word(),
            'conversation_id' => Conversation::factory(),
        ];
    }
}
