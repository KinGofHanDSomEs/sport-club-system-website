<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\UserPlan;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $schedules = Schedule::with('bookings.userPlan')
            ->where('status', 'scheduled')
            ->where('starts_at', '>', $now)
            ->orderBy('starts_at')
            ->get();

        $userPlans = UserPlan::with('plan.activities')
            ->where('is_suspended', false)
            ->whereHas('user', fn ($query) => $query->where('is_blocked', false)->where('role', 'user'))
            ->withCount(['bookings as reserved_visits' => fn ($query) => $query
                ->where('status', 'confirmed')
                ->whereHas('schedule', fn ($query) => $query->where('status', 'scheduled')->where('starts_at', '>', $now))])
            ->get();

        foreach ($schedules as $schedule) {
            $confirmed = $schedule['bookings']->where('status', 'confirmed')->count();
            $bookedUsers = $schedule['bookings']->pluck('userPlan.user_id');

            foreach ($userPlans as $userPlan) {
                if ($confirmed >= $schedule->capacity) {
                    break;
                }

                if ($bookedUsers->contains($userPlan->user_id)
                    || $userPlan->expires_at->lt($schedule->starts_at->copy()->startOfDay())
                    || $userPlan->visits_used + $userPlan->reserved_visits >= $userPlan->plan->visits_count
                    || ! $userPlan->plan->activities->contains($schedule->activity_id)) {
                    continue;
                }

                $status = $confirmed === 0 ? 'confirmed' : fake()->randomElement(['confirmed', 'cancelled']);
                Booking::factory()->create([
                    'schedule_id' => $schedule->id,
                    'user_plan_id' => $userPlan->id,
                    'status' => $status,
                ]);

                $bookedUsers->push($userPlan->user_id);
                if ($status === 'confirmed') {
                    $confirmed++;
                    $userPlan->reserved_visits++;
                }
            }
        }
    }
}
