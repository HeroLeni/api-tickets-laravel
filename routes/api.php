<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\DeviceController;

Route::middleware('throttle:api')->group(function () {

    // Auth
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);

    // Rutas protegidas
    Route::middleware('auth:sanctum')->group(function () {

        // Tickets
        Route::get('/tickets',          [TicketController::class, 'index']);
        Route::get('/tickets/{id}',     [TicketController::class, 'show']);
        Route::post('/tickets',         [TicketController::class, 'store']);
        Route::put('/tickets/{id}',     [TicketController::class, 'update']);
        Route::delete('/tickets/{id}',  [TicketController::class, 'destroy']);

        // Devices
        Route::get('/devices',          [DeviceController::class, 'index']);
        Route::post('/devices/assign',  [DeviceController::class, 'assign']);
    });
});
