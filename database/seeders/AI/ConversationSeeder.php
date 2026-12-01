<?php

namespace Database\Seeders\AI;

use App\Models\AI\Conversation;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        Conversation::factory()->create();
    }
}
