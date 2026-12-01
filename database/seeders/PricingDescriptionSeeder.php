<?php

namespace Database\Seeders;

use App\Models\PricingDescription;
use Illuminate\Database\Seeder;

class PricingDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        PricingDescription::factory()->create();
    }
}
