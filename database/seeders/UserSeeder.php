<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(['email' => 'roman@mail.ru'], [
            'password' => 'password',
            'name' => 'Роман',
            'email_verified_at' => now(),
            'role' => 'admin',
            'is_blocked' => false,
            'remember_token' => Str::random(10),
            'balance' => 100000,
        ]);

        User::firstOrCreate(['email' => 'vasilii@mail.ru'], [
            'password' => 'password',
            'name' => 'Василий',
            'email_verified_at' => now(),
            'role' => 'manager',
            'is_blocked' => false,
            'remember_token' => Str::random(10),
            'balance' => 100000,
        ]);

        $missing = 5 - User::where('role', 'user')->count();
        if ($missing > 0) {
            User::factory($missing)->create();
        }
    }
}
