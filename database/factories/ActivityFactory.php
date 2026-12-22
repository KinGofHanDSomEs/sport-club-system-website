<?php

namespace Database\Factories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Activity> */
class ActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Йога', 'Пилатес', 'Бокс', 'Силовая тренировка']),
        ];
    }
}
