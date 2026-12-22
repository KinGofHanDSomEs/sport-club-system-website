<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Plan;
use App\Models\PlanActivity;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PlanActivity> */
class PlanActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'plan_id' => Plan::factory(),
            'activity_id' => Activity::factory(),
        ];
    }
}
