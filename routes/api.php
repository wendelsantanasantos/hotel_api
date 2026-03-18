<?php

use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::apiResource('hotels', HotelController::class);
Route::apiResource('rooms', RoomController::class);
Route::apiResource('reservations', ReservationController::class);