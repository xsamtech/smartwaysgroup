<?php

namespace Database\Factories;

use App\Models\Pricing;
use App\Models\PricingDescription;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PricingDescription> */
class PricingDescriptionFactory extends Factory
{
    protected $model = PricingDescription::class;

    public function definition(): array
    {
        return [
            'description_title' => ['fr' => fake()->word(), 'en' => fake()->word()],
            'pricing_id' => Pricing::factory(),
        ];
    }
}
