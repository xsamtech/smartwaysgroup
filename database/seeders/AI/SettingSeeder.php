<?php

namespace Database\Seeders\AI;

use App\Models\AI\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::factory()->create();
    }
}
