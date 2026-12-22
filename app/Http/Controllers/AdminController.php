<?php

namespace App\Http\Controllers;

use App\Http\Constants\ErrorMessage as EM;
use App\Http\Constants\ValidationMessage as VM;
use App\Models\Activity;
use App\Models\Coach;
use App\Models\Plan;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class AdminController extends Controller
{
    // Coach

    public function createCoach(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'bail', 'string', 'max:255'],
            'phone' => ['required', 'bail', 'string', 'max:255', 'unique:coaches,phone'],
        ], [
            ...VM::baseMessages(),
            'max' => VM::MAX_STR_MSG,
            'unique' => 'Телефон уже используется другим пользователем!'
        ]);

        try {
            Coach::create($validated);

            return response()->json(['message' => 'Тренер создан!']);
        } catch (Throwable $e) {
            Log::error("AdminController.createCoach: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function updateCoach(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('coaches', 'id')->withoutTrashed()],
            'name' => ['required', 'bail', 'string', 'max:255'],
            'phone' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_STR_MSG,
            'unique' => 'Телефон уже используется другим пользователем!',
            'exists' => 'Тренер не найден!'
        ]);

        try {
            $coach = Coach::findOrFail($validated['id']);

            if ($coach->phone !== $validated['phone'] && Coach::where('phone', $validated['phone'])->exists()) {
                throw ValidationException::withMessages([
                    'phone' => ['Телефон занят!'],
                ]);
            }

            $coach->updateOrFail($validated);

            return response()->json(['message' => 'Данные тренера обновлены!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.updateCoach: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function deleteCoach(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('coaches', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Тренер не найден!'
        ]);

        try {
            Coach::findOrFail($validated['id'])->delete();

            return response()->json(['message' => 'Тренер удален!']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.deleteCoach: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }


    // Room

    public function createRoom(Request $request) {
        $validated = $request->validate([
            'number' => ['required', 'bail', 'string', 'max:255', 'unique:rooms,number'],
        ], [
            ...VM::baseMessages(),
            'max' => VM::MAX_STR_MSG,
            'unique' => 'Комната с таким номером уже существует!'
        ]);

        try {
            Room::create($validated);

            return response()->json(['message' => 'Помещение создано!']);
        } catch (Throwable $e) {
            Log::error("AdminController.createRoom: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function updateRoom(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('rooms', 'id')->withoutTrashed()],
            'number' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_STR_MSG,
            'exists' => 'Комната не найдена!'
        ]);

        try {
            $room = Room::findOrFail($validated['id']);

            if ($room->number !== $validated['number'] && Room::where('number', $validated['number'])->exists()) {
                throw ValidationException::withMessages([
                    'number' => ['Помещение уже используется в другой записи!'],
                ]);
            }

            $room->updateOrFail($validated);

            return response()->json(['message' => 'Данные помещения изменены!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.updateRoom: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function deleteRoom(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('rooms', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Комната не найдена!'
        ]);

        try {
            Room::findOrFail($validated['id'])->delete();

            return response()->json(['message' => 'Помещение удалено!']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.deleteRoom: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    // Activity

    public function createActivity(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'bail', 'string', 'max:255', 'unique:activities,name'],
        ], [
            ...VM::baseMessages(),
            'max' => VM::MAX_STR_MSG,
            'unique' => 'Занятие с таким названием уже существует!'
        ]);

        try {
            Activity::create($validated);

            return response()->json(['message' => 'Занятие создано!']);
        } catch (Throwable $e) {
            Log::error("AdminController.createActivity: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function updateActivity(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('activities', 'id')->withoutTrashed()],
            'name' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_STR_MSG,
            'exists' => 'Занятие не найдено!'
        ]);

        try {
            $activity = Activity::findOrFail($validated['id']);

            if ($activity->name !== $validated['name'] && Activity::where('name', $validated['name'])->exists()) {
                throw ValidationException::withMessages([
                    'name' => ['Занятие с таким названием уже используется!'],
                ]);
            }

            $activity->updateOrFail($validated);

            return response()->json(['message' => 'Данные занятия обновлены!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.updateActivity: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function deleteActivity(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('activities', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Занятие не найдено!'
        ]);

        try {
            Activity::findOrFail($validated['id'])->delete();

            return response()->json(['message' => 'Занятие удалено!']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.deleteActivity: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }


    // Plan

    public function createPlan(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'bail', 'string', 'max:255', 'unique:plans,name'],
            'duration_months' => ['required', 'bail', 'integer', 'min:1', 'max:60'],
            'visits_count' => ['required', 'bail', 'integer', 'min:1'],
            'price' => ['required', 'bail', 'decimal:0,2', 'min:1', 'max:999999.99'],
        ], [
            ...VM::baseMessages(),
            'name.max' => VM::MAX_STR_MSG,
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_INT_MSG,
            'decimal' => 'Укажите правильную цену!',
        ]);

        try {
            Plan::create($validated);

            return response()->json(['message' => 'Тариф создан!']);
        } catch (Throwable $e) {
            Log::error("AdminController.createPlan: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function updatePlan(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('plans', 'id')->withoutTrashed()],
            'name' => ['required', 'bail', 'string', 'max:255'],
            'duration_months' => ['required', 'bail', 'integer', 'min:1', 'max:60'],
            'visits_count' => ['required', 'bail', 'integer', 'min:1'],
            'price' => ['required', 'bail', 'decimal:0,2', 'min:1', 'max:999999.99'],
        ], [
            ...VM::baseMessages(),
            'name.max' => VM::MAX_STR_MSG,
            'min' => VM::MIN_INT_MSG,
            'max' => VM::MAX_INT_MSG,
            'decimal' => 'Укажите правильную цену!',
            'exists' => 'Тариф не найден!'
        ]);

        try {
            $plan = Plan::findOrFail($validated['id']);

            if ($plan->name !== $validated['name'] && Plan::where('name', $validated['name'])->exists()) {
                throw ValidationException::withMessages([
                    'name' => ['Тариф с таким названием уже используется!'],
                ]);
            }

            $plan->updateOrFail($validated);

            return response()->json(['message' => 'Данные тарифа обновлены!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.updatePlan: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function deletePlan(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('plans', 'id')->withoutTrashed()],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Тариф не найден!'
        ]);

        try {
            Plan::findOrFail($validated['id'])->delete();

            return response()->json(['message' => 'Тариф удален!']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.deletePlan: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    // User

    public function changeUserData(Request $request) {
        $validated = $request->validate([
            'id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('users', 'id')->withoutTrashed()],
            'email' => ['required', 'bail', 'email', 'max:255'],
            'password' => ['nullable', 'bail', 'string', 'min:8', 'max:255'],
            'name' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'id.min' => VM::MIN_INT_MSG,
            'min' => VM::MIN_STR_MSG,
            'max' => VM::MAX_STR_MSG,
            'exists' => 'Пользователь не найден!',
        ]);

        try {
            $user = User::findOrFail($validated['id']);

            if ($user->isAdmin()) {
                return response()->json(['message' => 'Нельзя изменять данные админа!'], 409);
            }

            if ($user->email !== $validated['email'] && User::where('email', $validated['email'])->exists()) {
                throw ValidationException::withMessages([
                    'email' => ['Почта занята!'],
                ]);
            }

            if (!isset($validated['password'])) {
                unset($validated['password']);
            }

            $user->updateOrFail($validated);

            return response()->json(['message' => 'Данные пользователя обновлены!']);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.changeUserData: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function blockUser(Request $request) {
        $validated = $request->validate([
            'user_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('users', 'id')->withoutTrashed()]
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Пользователь не найден!',
        ]);

        try {
            return DB::transaction(function () use ($validated) {
                $user = User::lockForUpdate()->findOrFail($validated['user_id']);

                if ($user->isAdmin()) {
                    return response()->json(['message' => 'Нельзя заблокировать админа!'], 409);
                }

                $user->is_blocked = true;
                $user->saveOrFail();
                $user->tokens()->delete();

                return response()->json(['message' => 'Пользователь заблокирован!']);
            });
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.blockUser: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function unblockUser(Request $request) {
        $validated = $request->validate([
            'user_id' => ['required', 'bail', 'integer', 'min:1', Rule::exists('users', 'id')->withoutTrashed()]
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_INT_MSG,
            'exists' => 'Пользователь не найден!',
        ]);

        try {
            $user = User::findOrFail($validated['user_id']);
            $user->is_blocked = false;
            $user->saveOrFail();

            return response()->json(['message' => 'Пользователь разблокирован!']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => EM::NOT_FOUND], 404);
        } catch (Throwable $e) {
            Log::error("AdminController.unblockUser: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }
}
