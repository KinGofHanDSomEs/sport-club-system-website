<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Plan;
use App\Models\PlanActivity;
use Illuminate\Database\Seeder;

class PlanActivitySeeder extends Seeder
{
    public function run(): void
    {
        $plans = Plan::doesntHave('activities')->orderBy('id')->get();
        $activities = Activity::all()->shuffle();

        if ($activities->isEmpty()) {
            return;
        }

        foreach ($plans as $i => $plan) {
            PlanActivity::create([
                'plan_id' => $plan->id,
                'activity_id' => $activities[$i % $activities->count()]->id,
            ]);
        }
    }
}
