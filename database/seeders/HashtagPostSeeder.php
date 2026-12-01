<?php

namespace Database\Seeders;

use App\Models\HashtagPost;
use Illuminate\Database\Seeder;

class HashtagPostSeeder extends Seeder
{
    public function run(): void
    {
        HashtagPost::factory()->create();
    }
}
