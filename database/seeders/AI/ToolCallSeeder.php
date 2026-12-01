<?php

namespace Database\Seeders\AI;

use App\Models\AI\ToolCall;
use Illuminate\Database\Seeder;

class ToolCallSeeder extends Seeder
{
    public function run(): void
    {
        ToolCall::factory()->create();
    }
}
