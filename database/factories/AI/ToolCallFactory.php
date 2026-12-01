<?php

namespace Database\Factories\AI;

use App\Models\AI\Message;
use App\Models\AI\ToolCall;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ToolCall> */
class ToolCallFactory extends Factory
{
    protected $model = ToolCall::class;

    public function definition(): array
    {
        return [
            'tool_name' => fake()->word(),
            'status' => 'pending',
            'ai_message_id' => Message::factory(),
        ];
    }
}
