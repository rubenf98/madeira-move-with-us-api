<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TransferController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('activities', ActivityController::class);
Route::apiResource('transfers', TransferController::class);
Route::apiResource('tours', TourController::class);
Route::apiResource('reservations', ReservationController::class);
