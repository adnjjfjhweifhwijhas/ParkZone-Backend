<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ParkingController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ParkingPlaceController;
use App\Http\Controllers\Api\PaymentController;



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/profile', [AuthController::class, 'updateProfile']);

    Route::get('/parkings', [ParkingController::class, 'index']);

    Route::get(
        '/parkings/{parking}/places',
        [ParkingPlaceController::class, 'index']
    );

    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::post('/reservations', [ReservationController::class, 'store']);

    Route::post(
        '/reservations/{id}/payment',
        [PaymentController::class, 'store']
    );

});