<?php

use App\Http\Controllers\Api\V1\Penempatan\PenempatanController;
use Illuminate\Support\Facades\Route;

Route::apiResource('penempatan', PenempatanController::class);
Route::get('penempatan/user/{user_id}/branch-area', [PenempatanController::class, 'getUserBranchArea']);
