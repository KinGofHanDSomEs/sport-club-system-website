<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Coach;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $activities = Activity::all()->shuffle();
        $lastStart = Schedule::max('starts_at');
        $startsAt = now()->max($lastStart ?? now());

        for ($i = Schedule::count(); $i < 10; $i++) {
            $startsAt->addHours(5);
            Schedule::factory()->create([
                'activity_id' => $activities[$i % $activities->count()]->id,
                'coach_id' => Coach::query()->inRandomOrder()->value('id'),
                'room_id' => Room::query()->inRandomOrder()->value('id'),
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addHours(fake()->numberBetween(1, 3)),
            ]);
        }
    }
}
