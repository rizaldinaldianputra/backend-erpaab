<?php
use App\Http\Controllers\Api\V1\Area\AreaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('area', AreaController::class);
