<?php

use App\Http\Controllers\Api\GoalApiController;
use App\Http\Controllers\Api\HabitApiController;
use App\Http\Controllers\Api\JournalApiController;
use App\Http\Controllers\Api\StatisticsApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    // Goals API
    Route::get('/goals', [GoalApiController::class, 'index']);
    Route::get('/goals/{id}', [GoalApiController::class, 'show']);

    // Habits API
    Route::get('/habits', [HabitApiController::class, 'index']);
    Route::get('/habits/{id}', [HabitApiController::class, 'show']);
    Route::get('/habits/{id}/statistics', [HabitApiController::class, 'statistics']);

    // Journal API
    Route::get('/journal', [JournalApiController::class, 'index']);
    Route::get('/journal/{id}', [JournalApiController::class, 'show']);

    // Statistics API
    Route::get('/statistics', [StatisticsApiController::class, 'index']);
});
