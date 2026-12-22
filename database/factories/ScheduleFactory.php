<?php

namespace Database\Factories;

use App\Models\Activity;
use App\Models\Coach;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/** @extends Factory<Schedule> */
class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'activity_id' => Activity::factory(),
            'coach_id' => Coach::factory(),
            'room_id' => Room::factory(),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+1 week'),
            'ends_at' => fn (array $attributes) => Carbon::parse($attributes['starts_at'])->addHour(),
            'capacity' => fake()->numberBetween(5, 25),
            'status' => 'scheduled',
        ];
    }
}
