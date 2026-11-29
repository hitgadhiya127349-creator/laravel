<?php

use App\Http\Controllers\WorkoutPlanController;
use Illuminate\Support\Facades\Route;

// Main SPA page
Route::get('/', [WorkoutPlanController::class, 'index']);

// JSON API endpoints
Route::prefix('api')->group(function () {
    Route::get('/plans', [WorkoutPlanController::class, 'apiList']);
    Route::get('/plans/meta', [WorkoutPlanController::class, 'apiMeta']);
    Route::get('/plans/{id}', [WorkoutPlanController::class, 'apiShow'])->where('id', '[0-9]+');
    Route::post('/plans', [WorkoutPlanController::class, 'apiStore']);
    Route::match(['put', 'patch'], '/plans/{id}', [WorkoutPlanController::class, 'apiUpdate'])->where('id', '[0-9]+');
    Route::delete('/plans/{id}', [WorkoutPlanController::class, 'apiDestroy'])->where('id', '[0-9]+');
});
