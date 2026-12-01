<?php

namespace Database\Factories;

use App\Models\Pricing;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Pricing> */
class PricingFactory extends Factory
{
    protected $model = Pricing::class;

    public function definition(): array
    {
        return [
            'pricing_name' => ['fr' => fake()->word(), 'en' => fake()->word()],
        ];
    }
}
