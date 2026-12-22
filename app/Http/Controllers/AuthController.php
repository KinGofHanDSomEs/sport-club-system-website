<?php

namespace App\Http\Controllers;

use App\Http\Constants\ErrorMessage as EM;
use App\Http\Constants\ValidationMessage as VM;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function me(Request $request) {
        return response()->json($request->user());
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'bail', 'email', 'max:255'],
            'password' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'max' => VM::MAX_STR_MSG,
        ]);

        try {
            if (!Auth::once($validated)) {
                throw ValidationException::withMessages([
                    'email' => [EM::INVALID_AUTH],
                    'password' => [EM::INVALID_AUTH],
                ]);
            }

            return DB::transaction(function () {
                $user = User::lockForUpdate()->find(Auth::id());

                if (!$user || $user->isBlocked()) {
                    return response()->json(['message' => 'Ваш аккаунт заблокирован!'], 403);
                }

                return response()->json([
                    'token' => $user->createToken('api-token')->plainTextToken,
                ]);
            });
        } catch (ValidationException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable $e) {
            Log::error("AuthController.login: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function register(Request $request) {
        $validated = $request->validate([
            'email' => ['required', 'bail', 'email', 'unique:users,email', 'max:255'],
            'password' => ['required', 'bail', 'string', 'min:8', 'max:255'],
            'name' => ['required', 'bail', 'string', 'max:255'],
        ], [
            ...VM::baseMessages(),
            'min' => VM::MIN_STR_MSG,
            'max' => VM::MAX_STR_MSG,
            'unique' => 'Почта занята!'
        ]);

        try {
            $user = User::query()->create($validated);

            return response()->json([
                'token' => $user->createToken('api-token')->plainTextToken,
            ]);
        } catch (Throwable $e) {
            Log::error("AuthController.register: catch exception",
                ['message' => $e->getMessage()]
            );

            return response()->json(['message' => EM::INTERNAL], 500);
        }
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Вы вышли со своего аккаунта']);
    }
}
