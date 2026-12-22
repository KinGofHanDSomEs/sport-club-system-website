<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->middleware('block');
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('block')->prefix('/content')->group(function () {
        Route::get('/index', [PageController::class, 'loadIndexPage']);
        Route::get('/plan', [PageController::class, 'loadPlanPage']);
        Route::get('/schedule', [PageController::class, 'loadSchedulePage']);
        Route::get('/booking', [PageController::class, 'loadBookingPage']);
        Route::get('/admin', [PageController::class, 'loadAdminPage'])->middleware('admin');
        Route::get('/manager', [PageController::class, 'loadManagerPage'])->middleware('manager');
        Route::get('/profile', [PageController::class, 'loadProfilePage']);
    });

    Route::middleware('block')->group(function () {
        Route::put('/account', [UserController::class, 'changeAccountInfo']);
        Route::patch('/account/password', [UserController::class, 'changeAccountPassword']);
        Route::patch('/account/deposit', [UserController::class, 'depositMoney']);

        Route::post('/plan/buy', [UserController::class, 'buyPlan']);
        Route::post('/booking/submit', [UserController::class, 'submitBooking']);
        Route::patch('/booking/cancel', [UserController::class, 'cancelBooking']);
    });

    Route::middleware(['manager', 'block'])->prefix('/manager')->group(function () {
        Route::post('/plan/activity', [ManagerController::class, 'addActivityToPlan']);
        Route::delete('/plan/activity', [ManagerController::class, 'removeActivityFromPlan']);

        Route::post('/schedule', [ManagerController::class, 'createSchedule']);
        Route::patch('/schedule/complete', [ManagerController::class, 'completeSchedule']);
        Route::patch('/schedule/cancel', [ManagerController::class, 'cancelSchedule']);

        Route::patch('/booking/cancel', [ManagerController::class, 'cancelBooking']);
    });

    Route::middleware('admin')->prefix('/admin')->group(function () {
        Route::post('/coach', [AdminController::class, 'createCoach']);
        Route::put('/coach', [AdminController::class, 'updateCoach']);
        Route::delete('/coach', [AdminController::class, 'deleteCoach']);

        Route::post('/room', [AdminController::class, 'createRoom']);
        Route::put('/room', [AdminController::class, 'updateRoom']);
        Route::delete('/room', [AdminController::class, 'deleteRoom']);

        Route::post('/activity', [AdminController::class, 'createActivity']);
        Route::put('/activity', [AdminController::class, 'updateActivity']);
        Route::delete('/activity', [AdminController::class, 'deleteActivity']);

        Route::post('/plan', [AdminController::class, 'createPlan']);
        Route::put('/plan', [AdminController::class, 'updatePlan']);
        Route::delete('/plan', [AdminController::class, 'deletePlan']);

        Route::put('/user/data', [AdminController::class, 'changeUserData']);
        Route::patch('/user/block', [AdminController::class, 'blockUser']);
        Route::patch('/user/unblock', [AdminController::class, 'unblockUser']);
    });
});
