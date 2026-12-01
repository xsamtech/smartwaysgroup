<?php

namespace Database\Factories;

use App\CategoryType;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Category> */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'category_name' => ['fr' => fake()->word(), 'en' => fake()->word()],
            'for_type' => CategoryType::Product,
        ];
    }
}
