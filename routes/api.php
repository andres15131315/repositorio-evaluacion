<?php

use App\Http\Controllers\Api\ConfigurationController;
use App\Http\Controllers\Api\InterestPlaceController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\StatisticController;
use App\Http\Controllers\Api\RewardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('interest_place', InterestPlaceController::class);
Route::apiResource('profiles', ProfileController::class);



Route::apiResource('statistics', StatisticController::class);
Route::apiResource('rewards', RewardController::class);


Route::apiResource('configurations', ConfigurationController::class);
