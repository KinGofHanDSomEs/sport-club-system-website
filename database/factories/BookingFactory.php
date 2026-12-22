<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Plan;
use App\Models\Schedule;
use App\Models\UserPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Booking> */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['confirmed', 'cancelled']);

        return [
            'schedule_id' => Schedule::factory(),
            'user_plan_id' => function (array $attributes) {
                $schedule = Schedule::findOrFail($attributes['schedule_id']);
                $plan = Plan::factory()->hasAttached($schedule->activity)->create();

                return UserPlan::factory()->for($plan)->state([
                    'expires_at' => $schedule->starts_at->copy()->addMonthsNoOverflow($plan->duration_months),
                ]);
            },
            'status' => $status,
            'message' => fn (array $attributes) => $attributes['status'] === 'cancelled' ? fake()->text() : null,
        ];
    }
}
