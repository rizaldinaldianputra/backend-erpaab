<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task\TaskController;
Route::prefix('tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index']);
    Route::post('/', [TaskController::class, 'store']);
    Route::get('{task}', [TaskController::class, 'show']);
    Route::put('{task}', [TaskController::class, 'update']);
    Route::delete('{task}', [TaskController::class, 'destroy']);
    Route::post('{task}/status', [TaskController::class, 'changeStatus']);
});
