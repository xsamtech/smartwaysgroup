<?php

namespace Database\Factories\AI;

use App\Models\AI\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Setting> */
class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        return [
            'provider' => fake()->word(),
            'model' => fake()->word(),
            'temperature' => 1,
            'max_tokens' => 1,
            'stream' => false,
            'enabled' => false,
        ];
    }
}
