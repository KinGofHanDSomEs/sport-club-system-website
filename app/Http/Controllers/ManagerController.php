<?php

namespace App\Http\Controllers;

use App\Http\Constants\ErrorMessage as EM;
use App\Http\Constants\ValidationMessage as VM;
use App\Models\Activity;
use App\Models\Booking;
use App\Models\Coach;
use App\Models\Plan;
use App\Models\PlanActivity;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ManagerController extends Controller
{
    // Plan

    public function addActivityToPlan(Request $request) {
        $validated = $request->validate([
            'plan_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('plans', 'id')->withoutTrashed()],
            'activity_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('activities', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'plan_id.exists' => 'Тариф не найден!',
            'activity_id.exists' => 'Занятие не найдено!',
        ]);

        try {
            PlanActivity::restoreOrCreate([
                'plan_id' => $validated['plan_id'],
                'activity_id' => $validated['activity_id'],
            ]);

            return response()->json(['message' => 'Занятие прикреплено к тарифу!']);
        } catch (Throwable $e) {
            Log::error("ManagerController.addActivityToPlan: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function removeActivityFromPlan(Request $request) {
        $validated = $request->validate([
            'plan_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('plans', 'id')->withoutTrashed()],
            'activity_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('activities', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'plan_id.exists' => 'Тариф не найден!',
            'activity_id.exists' => 'Занятие не найдено!',
        ]);

        try {
            PlanActivity::query()->where('plan_id', $validated['plan_id'])
                ->where('activity_id', $validated['activity_id'])
                ->first()?->delete();

            return response()->json(['message' => 'Занятие откреплено от тарифа!']);
        } catch (Throwable $e) {
            Log::error("ManagerController.removeActivityFromPlan: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }


    // Schedule

    public function createSchedule(Request $request) {
        $validated = $request->validate([
            'activity_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('activities', 'id')->withoutTrashed()],
            'coach_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('coaches', 'id')->withoutTrashed()],
            'room_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('rooms', 'id')->withoutTrashed()],
            'starts_at' => ['required', 'bail', 'date', 'date_format:Y-m-d H:i', 'after:now'],
            'ends_at' => ['required', 'bail', 'date', 'date_format:Y-m-d H:i', 'after:starts_at'],
            'capacity' => ['required', 'bail', 'integer', 'min:1'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'date_format' => 'Укажите дату и время в формате ГГГГ-ММ-ДД ЧЧ:ММ!',
            'starts_at.after' => 'Дата начала должна быть позже текущего времени!',
            'ends_at.after' => 'Дата окончания должна быть позже даты начала!',
            'activity_id.exists' => 'Занятие не найдено!',
            'coach_id.exists' => 'Тренер не найден!',
            'room_id.exists' => 'Помещение не найдено!',

        ]);

        try {
            return DB::transaction(function () use ($validated) {
                Coach::lockForUpdate()->findOrFail($validated['coach_id']);
                Room::lockForUpdate()->findOrFail($validated['room_id']);

                $schedule = Schedule::where('status', 'scheduled')
                    ->where('starts_at', '<', $validated['ends_at'].':00')
                    ->where('ends_at', '>', $validated['starts_at'].':00')
                    ->where(function ($query) use ($validated) {
                        $query->where('coach_id', $validated['coach_id'])->orWhere('room_id', $validated['room_id']);
                    })->first();

                if ($schedule) {
                    if ($schedule->coach_id == $validated['coach_id']) $errorMessage = 'Тренер в выбранный период уже занят!';
                    else $errorMessage = 'Помещение в выбранный период уже занято!';

                    throw ValidationException::withMessages([
                        'starts_at' => [$errorMessage],
                        'ends_at' => [$errorMessage]
                    ]);
                }

                Schedule::create([
                    ...$validated,
                    'status' => 'scheduled',
                ]);

                return response()->json(['message' => 'Тренировка создана!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error("ManagerController.createSchedule: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function completeSchedule(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('schedules', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Расписание не найдено!',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $schedule = Schedule::lockForUpdate()->findOrFail($validated['id']);

                if ($schedule->status !== 'scheduled') {
                    return response()->json(['message' => EM::SCHEDULE_ENDED], 409);
                }

                if ($schedule->ends_at->isFuture()) {
                    return response()->json(['message' => 'Тренировка ещё не закончилась!'], 409);
                }

                $schedule->updateOrFail(['status' => 'completed']);

                return response()->json(['message' => 'Тренировка проведена!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::SCHEDULE_NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("ManagerController.completeSchedule: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function cancelSchedule(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('schedules', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Расписание не найдено!',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $schedule = Schedule::lockForUpdate()->findOrFail($validated['id']);

                if ($schedule->status !== 'scheduled' || $schedule->ends_at->lte(now())) {
                    return response()->json(['message' => EM::SCHEDULE_ENDED], 409);
                }

                $bookings = $schedule->bookings()->where('status', 'confirmed')
                    ->orderBy('user_plan_id')->lockForUpdate()->get();

                foreach ($bookings as $booking) {
                    $booking->updateOrFail([
                        'status' => 'cancelled',
                        'message' => 'Занятие отменено менеджером!'
                    ]);

                    $booking->userPlan()->lockForUpdate()->firstOrFail()->increment('visits_left');
                }

                $schedule->updateOrFail(['status' => 'cancelled']);

                return response()->json(['message' => 'Тренировка отменена!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("ManagerController.cancelSchedule: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    // Bookings

    public function cancelBooking(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('bookings', 'id')->withoutTrashed()],
            'message' => ['required', 'bail', 'string'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Заявка не найдена!',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $schedule = Schedule::whereHas('bookings', fn ($query) => $query->whereKey($validated['id']))
                    ->lockForUpdate()->firstOrFail();
                $booking = $schedule->bookings()->lockForUpdate()->findOrFail($validated['id']);
                $userPlan = $booking->userPlan()->lockForUpdate()->firstOrFail();

                if ($booking->status === 'cancelled') {
                    return response()->json(['message' => EM::BOOKING_ALREADY_CANCELLED], 409);
                }

                if ($schedule->status !== 'scheduled' || $schedule->ends_at->lte(now())) {
                    return response()->json(['message' => 'Эту запись уже нельзя отменить!'], 409);
                }

                $booking->updateOrFail([
                    'status' => 'cancelled',
                    'message' => $validated['message'],
                ]);

                $userPlan->increment('visits_left');

                return response()->json(['message' => 'Заявка отменена!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::BOOKING_NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("ManagerController.cancelBooking: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    // TODO: manage user actions
}
