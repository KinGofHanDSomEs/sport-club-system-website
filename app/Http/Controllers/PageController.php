<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\Coach;
use App\Models\Plan;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function loadIndexPage(Request $request) {
        $user = $request->user();
        $now = CarbonImmutable::now()->locale('ru');
        $selector = app('translator')->getSelector();

        $myBookings = fn ($query) => $query->where('status', 'confirmed')
            ->whereHas('userPlan', fn ($query) => $query->where('user_id', $user->id));

        $nextSchedule = Schedule::with(['activity', 'coach', 'room'])
            ->whereHas('bookings', $myBookings)
            ->where('status', 'scheduled')->where('ends_at', '>', $now)
            ->orderBy('starts_at')->first();

        $userPlans = $user->userPlans()->with('plan')
            ->where('visits_left', '>', 0)->where('expires_at', '>=', $now->toDateString())
            ->orderBy('expires_at')->limit(2)->get();

        foreach ($userPlans as $userPlan) {
            $userPlan->progress = min(100, 100 * $userPlan->visits_left / max(1, $userPlan->plan->visits_count));
        }

        $schedules = Schedule::with(['activity', 'coach', 'room'])
            ->withCount(['bookings' => fn ($query) => $query->where('status', 'confirmed')])
            ->withExists(['bookings as is_booked' => $myBookings])
            ->where('status', 'scheduled')->where('ends_at', '>', $now)
            ->whereBetween('starts_at', [$now->startOfDay(), $now->endOfDay()])
            ->orderBy('starts_at')->limit(4)->get();

        foreach ($schedules as $schedule) {
            $schedule->places = max(0, $schedule->capacity - $schedule->bookings_count);
            $schedule->places_label = $selector->choose('место|места|мест', $schedule->places, 'ru');
        }

        $plans = Plan::orderBy('price')->limit(3)->get();
        foreach ($plans as $plan) {
            $plan->visits_label = $selector->choose('занятие|занятия|занятий', $plan->visits_count, 'ru');
            $plan->duration_label = $selector->choose('месяц|месяца|месяцев', $plan->duration_months, 'ru');
        }

        return response()->json(['html' => view('content.index', compact('user', 'now', 'nextSchedule', 'userPlans', 'schedules', 'plans'))->render()]);
    }

    public function loadPlanPage(Request $request) {
        $user = User::with('userPlans.plan')->find($request->user()->id);
        $plans = Plan::with('activities')->get();

        return response()->json(['html' => view('content.plan', compact('user', 'plans'))->render()]);
    }

    public function loadSchedulePage(Request $request) {
        $today = CarbonImmutable::today()->locale('ru');
        $date = $request->query('date');
        $day = is_string($date) && CarbonImmutable::hasFormat($date, 'Y-m-d')
            ? CarbonImmutable::parse($date)->locale('ru')
            : $today;
        $monday = $day->startOfWeek(CarbonImmutable::MONDAY);
        $week = collect(range(0, 6))->map(fn ($offset) => $monday->addDays($offset));

        $userPlans = $request->user()->userPlans()->with('plan.activities')->get();
        $plansByActivity = $userPlans
            ->filter(fn ($userPlan) => $userPlan->visits_left > 0 && $userPlan->expires_at->gte($day))
            ->groupBy(fn ($userPlan) => $userPlan->plan?->activities->modelKeys() ?? []);

        $myBookings = fn ($query) => $query->where('status', 'confirmed')
            ->whereIn('user_plan_id', $userPlans->modelKeys());

        $schedules = Schedule::with(['activity', 'coach', 'room'])
            ->withCount(['bookings' => fn ($query) => $query->where('status', 'confirmed')])
            ->withMin(['bookings as booking_id' => $myBookings], 'id')
            ->whereBetween('starts_at', [$day, $day->endOfDay()])
            ->orderBy('starts_at')->get();

        foreach ($schedules as $schedule) {
            $schedule->places = max(0, $schedule->capacity - $schedule->bookings_count);
            $schedule->setRelation('userPlans', $plansByActivity->get($schedule->activity_id, collect()));
        }

        return response()->json(['html' => view('content.schedule', compact('today', 'day', 'week', 'schedules'))->render()]);
    }

    public function loadBookingPage(Request $request) {
        $bookings = Booking::with(['schedule.activity', 'schedule.coach', 'schedule.room', 'userPlan.plan'])
            ->whereHas('userPlan', fn ($query) => $query->where('user_id', $request->user()->id))
            ->whereHas('schedule')->get()
            ->sortBy(fn ($booking) => $booking->schedule->starts_at);

        $now = now();
        [$active, $history] = $bookings->partition(fn ($booking) =>
            $booking->status === 'confirmed' && $booking->schedule->status === 'scheduled'
            && $booking->schedule->ends_at->gt($now)
        );

        $history = $history->reverse();
        $date = $request->query('date');
        $date = is_string($date) && CarbonImmutable::hasFormat($date, 'Y-m-d') ? $date : null;

        return response()->json(['html' => view('content.booking', compact('active', 'history', 'now', 'date'))->render()]);
    }

    public function loadAdminPage(Request $request) {
        $sections = ['coach' => 'Тренеры', 'room' => 'Залы', 'activity' => 'Занятия', 'plan' => 'Тарифы', 'user' => 'Пользователи'];
        $section = $request->query('section');
        if (!in_array($section, array_keys($sections), true)) $section = 'coach';

        $query = match ($section) {
            'coach' => Coach::query(),
            'room' => Room::query(),
            'activity' => Activity::query(),
            'plan' => Plan::query(),
            'user' => User::select('id', 'name', 'email', 'role', 'is_blocked'),
        };

        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $column = $section === 'room' ? 'number' : 'name';
        if ($search !== '') {
            $query->where(function ($query) use ($column, $search, $section) {
                $query->where($column, 'like', "%$search%");
                if ($section === 'coach') $query->orWhere('phone', 'like', "%$search%");
                if ($section === 'user') $query->orWhere('email', 'like', "%$search%");
            });
        }

        $records = $query->orderBy($column)->orderBy('id')->paginate(10)
            ->withPath(route('admin'))->appends(compact('section', 'search'));

        return response()->json(['html' => view('content.admin', compact('sections', 'section', 'search', 'records'))->render()]);
    }

    public function loadManagerPage(Request $request) {
        $sections = ['schedule' => 'Расписание', 'booking' => 'Заявки', 'plan' => 'Состав тарифов'];
        $section = $request->query('section');
        if (!in_array($section, array_keys($sections), true)) $section = 'schedule';

        $now = CarbonImmutable::now()->locale('ru');
        $date = $request->query('date');
        $day = is_string($date) && CarbonImmutable::hasFormat($date, 'Y-m-d')
            ? CarbonImmutable::parse($date)->locale('ru')
            : $now->startOfDay();
        $date = $day->toDateString();
        $data = compact('sections', 'section', 'now', 'day', 'date');

        if ($section === 'plan') {
            $data['activities'] = Activity::orderBy('name')->get();
            $data['plans'] = Plan::with('activities')->orderBy('name')->paginate(10)
                ->withPath(route('manager'))->appends(compact('section'));
        } else {
            $schedules = Schedule::with(['activity', 'coach', 'room'])
                ->whereBetween('starts_at', [$day, $day->endOfDay()])->orderBy('starts_at');

            if ($section === 'schedule') {
                $data['activities'] = Activity::orderBy('name')->get();
                $data['coaches'] = Coach::orderBy('name')->get();
                $data['rooms'] = Room::orderBy('number')->get();
                $data['schedules'] = $schedules->withCount(['bookings' => fn ($query) => $query->where('status', 'confirmed')])->get();
            } else {
                $scheduleId = $request->integer('schedule_id');
                $data['schedules'] = $schedules->get();
                $data['scheduleId'] = $scheduleId;
                $data['bookings'] = Booking::with(['schedule.activity', 'userPlan.user:id,name,email', 'userPlan.plan'])
                    ->whereIn('schedule_id', $data['schedules']->modelKeys())
                    ->when($scheduleId, fn ($query) => $query->where('schedule_id', $scheduleId))
                    ->orderByDesc('id')->paginate(10)->withPath(route('manager'))
                    ->appends(['section' => $section, 'date' => $date, 'schedule_id' => $scheduleId]);
            }
        }

        return response()->json(['html' => view('content.manager', $data)->render()]);
    }

    public function loadProfilePage(Request $request) {
        $user = $request->user();

        return response()->json(['html' => view('content.profile', compact('user'))->render()]);
    }
}

