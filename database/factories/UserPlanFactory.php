<?php

namespace Database\Factories;

use App\Models\Plan;
use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<UserPlan> */
class UserPlanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'plan_id' => Plan::factory(),
            'expires_at' => fn (array $attributes) => today()->addMonthsNoOverflow(
                Plan::findOrFail($attributes['plan_id'])->duration_months
            ),
            'visits_left' => fn (array $attributes) => Plan::findOrFail($attributes['plan_id'])->visits_count - fake()->numberBetween(1, 3),
        ];
    }
}
