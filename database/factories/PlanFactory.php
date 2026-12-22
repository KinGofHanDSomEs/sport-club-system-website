<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Plan> */
class PlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->jobTitle(),
            'duration_months' => fake()->randomElement([1, 3, 6, 12]),
            'visits_count' => fake()->randomElement([4, 8, 12, 24]),
            'price' => fake()->randomFloat(2, 1000, 15000),
        ];
    }
}
