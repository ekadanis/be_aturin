<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ForgotPasswordController;
use App\Http\Controllers\Api\ResetPasswordController;
use App\Http\Controllers\Api\AlarmController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\ProfilController;
use App\Http\Controllers\Api\ScheduleDashboardController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\FCMController;
use Illuminate\Notifications\Action;
use App\Http\Controllers\Api\RedisTestController;

// Public routes
Route::prefix('v1')->group(function () {
    Route::get('/tes-sample-bicycle', [RedisTestController::class, 'getSampleBicycle']); //testing
    // Route::get('/tes-redis', [RedisTestController::class, 'testCache']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/reset-password', [ResetPasswordController::class, 'reset']);
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);
    Route::get('/tes-redis', [RedisTestController::class, 'testCache']);

    // Protected routes
    Route::middleware('auth:api')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::prefix('alarms')->group(function () {
            Route::get('/', [AlarmController::class, 'index']);
            Route::post('/', [AlarmController::class, 'store']);
            Route::get('/{slug}', [AlarmController::class, 'show']);
            Route::patch('/{slug}', [AlarmController::class, 'update']);
            Route::delete('/{slug}', [AlarmController::class, 'destroy']);
        });

        Route::prefix('activities')->group(function () {
            Route::get('/', [ActivityController::class, 'index']);
            Route::get('/today', [ActivityController::class, 'getActivityToday']);
            Route::post('/', [ActivityController::class, 'store']);
            Route::get('/{slug}', [ActivityController::class, 'show']);
            Route::patch('/{slug}', [ActivityController::class, 'update']);
            Route::delete('/{slug}', [ActivityController::class, 'destroy']);
        });

        Route::prefix('tasks')->group(function () {
            Route::get('/', [TaskController::class, 'index']);
            Route::get('/today', [TaskController::class, 'getTasksToday']);
            Route::get('/uncompleted-today', [TaskController::class, 'getUnCompletedTasksToday']);
            Route::post('/', [TaskController::class, 'store']);
            Route::get('/{slug}', [TaskController::class, 'show']);
            Route::patch('/{slug}', [TaskController::class, 'update']);
            Route::delete('/{slug}', [TaskController::class, 'destroy']);

            // Task Dashboard
            Route::get('/dashboard/summary', [TaskController::class, 'getDashboardSummary']); //untuk count semua tugas sesuai statusnya
            Route::get('/dashboard/by-status', [TaskController::class, 'taskByStatus']); //buat filter tugas berdasarkan status
            Route::get('/dashboard/late-count', [TaskController::class, 'countLateTasks']); //buat ngitungin tugas yang terlambat
        });

        Route::prefix('profile')->group(function () {
            Route::get('/me', [ProfilController::class, 'me']);
            Route::patch('/edit', [ProfilController::class, 'editProfile']);
            Route::get('/banner', [ProfilController::class, 'getBannerProfile']);
            Route::get('/alarmGlobal', [ProfilController::class, 'getGlobalAlarmStatus']);
            Route::put('/alarmGlobal', [ProfilController::class, 'switchGlobalAlarmStatus']);
        });


        // Schedule Dashboard
        Route::prefix('schedules')->group(function(){
            Route::get('/by-category-and-date', [ScheduleDashboardController::class, 'scheduleByCategoryAndDate']);
            Route::get('/detail-by-date', [ScheduleDashboardController::class, 'schedulesDetailByDate']);
        });

        // Notifikasi FCM
        Route::prefix('fcm')->group(function () {
            Route::post('/register-token', [FCMController::class, 'registerToken']);
            Route::post('/test-notification', [FCMController::class, 'sendTestNotification']);
            Route::post('/broadcast', [FCMController::class, 'sendBroadcast']); // For admin
        });
    });
});

