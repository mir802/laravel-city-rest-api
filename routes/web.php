<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CityController;
Route::apiResource('cities', CityController::class);