<?php

namespace Database\Seeders;

use App\Models\Coach;
use Illuminate\Database\Seeder;

class CoachSeeder extends Seeder
{
    public function run(): void
    {
        $missing = 5 - Coach::count();
        if ($missing > 0) {
            Coach::factory($missing)->create();
        }
    }
}
