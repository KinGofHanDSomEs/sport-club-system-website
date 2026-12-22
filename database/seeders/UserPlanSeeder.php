<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Database\Seeder;

class UserPlanSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->where('role', 'user')->get();

        foreach ($users as $user) {
            $planIds = $user->userPlans()->pluck('plan_id')->unique();
            if ($planIds->count() >= 2) {
                continue;
            }

            $plans = Plan::whereNotIn('id', $planIds)->inRandomOrder()->limit(2 - $planIds->count())->get();

            foreach ($plans as $plan) {
                UserPlan::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'expires_at' => today()->addMonthsNoOverflow($plan->duration_months),
                    'visits_left' => fake()->numberBetween(0, max(0, $plan->visits_count - 1)),
                ]);
            }
        }
    }
}
