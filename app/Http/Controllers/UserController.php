<?php

namespace App\Http\Controllers;

use App\Http\Constants\ErrorMessage as EM;
use App\Http\Constants\ValidationMessage as VM;
use App\Models\Booking;
use App\Models\Plan;
use App\Models\Schedule;
use App\Models\User;
use App\Models\UserPlan;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class UserController extends Controller
{
    // Account

    public function changeAccountInfo(Request $request) {
        $validated = $request->validate([
            'email' => ['required', 'bail', 'email', 'max:255'],
            'name' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'max' => VM::MAX_STR_MSG,
        ]);

        try {
            $user = $request->user();

            if ($user->email !== $validated['email'] && User::where('email', $validated['email'])->exists()) {
                throw ValidationException::withMessages([
                    'email' => ['Почта занята!'],
                ]);
            }

            $user->updateOrFail($validated);

            return response()->json(['message' => 'Данные изменены!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error("UserController.changeAccountInfo: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function changeAccountPassword(Request $request) {
        $validated = $request->validate([
            'current_password' => ['required', 'bail', 'string', 'max:255'],
            'password' => ['required', 'bail', 'string', 'min:8', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_STR_MSG,
            'max' => VM::MAX_STR_MSG,
        ]);

        try {
            $user = $request->user();

            if (!Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Текущий пароль указан неверно!'],
                ]);
            }

            unset($validated['current_password']);

            $user->updateOrFail($validated);

            return response()->json(['message' => 'Пароль изменен!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error("UserController.changeAccountPassword: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function depositMoney(Request $request) {
        $validated = $request->validate([
            'money' => ['required', 'bail', 'decimal:0,2', 'min:10', 'max:999999.99'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_INT_MSG,
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                $user = User::lockForUpdate()->findOrFail($request->user()->id);
                $balance = round($user->balance + $validated['money'], 2);

                if ($balance > 999999.99) {
                    return response()->json(['message' => 'Максимальный баланс — 999 999,99 ₽!'], 409);
                }

                $user->balance = $balance;
                $user->saveOrFail();

                return response()->json(['message' => 'Денежные средства внесены!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::USER_NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("UserController.depositMoney: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    // Plan

    public function buyPlan(Request $request) {
        $validated = $request->validate([
            'plan_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('plans', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_INT_MSG,
            'exists' => 'Тариф не найден!',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                $user = User::lockForUpdate()->findOrFail($request->user()->id);
                $plan = Plan::lockForUpdate()->findOrFail($validated['plan_id']);

                if ($user->balance < $plan->price) {
                    return response()->json(['message' => 'Недостаточно средств!'], 409);
                }

                $user->balance = round($user->balance - $plan->price, 2);
                $user->saveOrFail();

                $userPlan = $user->userPlans()->where('plan_id', $plan->id)->lockForUpdate()->first();

                if (empty($userPlan)) {
                    UserPlan::create([
                        'user_id' => $user->id,
                        'plan_id' => $plan->id,
                        'expires_at' => today()->addMonthsNoOverflow($plan->duration_months),
                        'visits_left' => $plan->visits_count,
                    ]);
                } else {
                    $userPlan->expires_at = $userPlan->expires_at->max(today())->addMonthsNoOverflow($plan->duration_months);
                    $userPlan->visits_left += $plan->visits_count;
                    $userPlan->saveOrFail();
                }

                return response()->json(['message' => 'Тариф приобретен!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("UserController.buyPlan: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    // Booking

    public function submitBooking(Request $request) {
        $validated = $request->validate([
            'schedule_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('schedules', 'id')->withoutTrashed()],
            'user_plan_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('user_plans', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'schedule_id.exists' => 'Расписание не найдено!',
            'user_plan_id.exists' => 'Ваш тариф не найден!',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                $schedule = Schedule::lockForUpdate()->findOrFail($validated['schedule_id']);

                if ($schedule->status !== 'scheduled' || $schedule->starts_at->lte(now())) {
                    return response()->json(['message' => 'Запись на эту тренировку закрыта!'], 409);
                }

                $userPlan = UserPlan::with('plan.activities')->where('user_id', $request->user()->id)
                    ->lockForUpdate()->findOrFail($validated['user_plan_id']);

                $bookings = $schedule->bookings()->where('status', 'confirmed');

                if ((clone $bookings)->whereHas('userPlan', fn ($query) => $query->where('user_id', $request->user()->id))->exists()) {
                    return response()->json(['message' => 'Вы уже записаны на эту тренировку!'], 409);
                }

                if ($bookings->count() >= $schedule->capacity) {
                    return response()->json(['message' => 'Места для бронирования закончились!'], 409);
                }

                if (!$userPlan->plan->activities->contains($schedule->activity_id)) {
                    return response()->json(['message' => 'Ваш тариф не содержит занятия из тренировки!'], 409);
                }

                if ($userPlan->expires_at->lt($schedule->starts_at->startOfDay())) {
                    return response()->json(['message' => 'Ваш тариф не действует на дату тренировки!'], 409);
                }

                if ($userPlan->visits_left <= 0) {
                    return response()->json(['message' => 'Количество посещений в Вашем тарифе закончилось!'], 409);
                }

                Booking::updateOrCreate([
                    'schedule_id' => $schedule->id,
                    'user_plan_id' => $userPlan->id,
                ], [
                    'status' => 'confirmed',
                    'message' => null,
                ]);

                $userPlan->decrement('visits_left');

                return response()->json(['message' => 'Вы записались на тренировку!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => $e->getModel() === Schedule::class ? EM::SCHEDULE_NOT_FOUND : EM::USER_PLAN_NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("UserController.submitBooking: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function cancelBooking(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('bookings', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Заявка не найдена!',
        ]);

        try {
            return DB::transaction(function () use ($request, $validated) {
                $schedule = Schedule::whereHas('bookings', fn ($query) => $query->whereKey($validated['id']))
                    ->lockForUpdate()->firstOrFail();
                $booking = $schedule->bookings()->lockForUpdate()->findOrFail($validated['id']);
                $userPlan = $booking->userPlan()->lockForUpdate()->firstOrFail();

                if ($userPlan->user_id !== $request->user()->id) {
                    return response()->json(['message' => 'У Вас нет такой заявки!'], 409);
                }

                if ($booking->status === 'cancelled') {
                    return response()->json(['message' => EM::BOOKING_ALREADY_CANCELLED], 409);
                }

                if ($schedule->status !== 'scheduled' || $schedule->starts_at->lte(now())) {
                    return response()->json(['message' => 'Эту запись уже нельзя отменить!'], 409);
                }

                $booking->updateOrFail([
                    'status' => 'cancelled',
                ]);

                $userPlan->increment('visits_left');

                return response()->json(['message' => 'Заявка отменена!']);
            }, 3);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::BOOKING_NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("UserController.cancelBooking: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }
}
