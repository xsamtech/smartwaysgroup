<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Specification;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Specification> */
class SpecificationFactory extends Factory
{
    protected $model = Specification::class;

    public function definition(): array
    {
        return [
            'spec_content' => ['fr' => fake()->word(), 'en' => fake()->word()],
            'product_id' => Product::factory(),
        ];
    }
}
