<?php

namespace Database\Seeders;

use App\Models\CustomerOrder;
use Illuminate\Database\Seeder;

class CustomerOrderSeeder extends Seeder
{
    public function run(): void
    {
        CustomerOrder::factory()->create();
    }
}
