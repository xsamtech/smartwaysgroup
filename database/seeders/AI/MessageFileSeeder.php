<?php

namespace Database\Seeders\AI;

use App\Models\AI\MessageFile;
use Illuminate\Database\Seeder;

class MessageFileSeeder extends Seeder
{
    public function run(): void
    {
        MessageFile::factory()->create();
    }
}
