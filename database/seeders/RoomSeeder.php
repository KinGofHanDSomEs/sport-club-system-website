<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $missing = 5 - Room::count();
        if ($missing > 0) {
            Room::factory($missing)->create();
        }
    }
}
