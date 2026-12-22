<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $missing = 5 - Plan::count();
        if ($missing > 0) {
            Plan::factory($missing)->create();
        }
    }
}
