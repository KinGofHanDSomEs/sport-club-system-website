<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->call([
                UserSeeder::class,
                PlanSeeder::class,
                ActivitySeeder::class,
                CoachSeeder::class,
                RoomSeeder::class,
                PlanActivitySeeder::class,
                UserPlanSeeder::class,
                ScheduleSeeder::class,
                BookingSeeder::class,
            ]);
        });
    }
}
