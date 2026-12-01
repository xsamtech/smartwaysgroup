<?php

namespace Database\Seeders\AI;

use App\Models\AI\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        Message::factory()->create();
    }
}
