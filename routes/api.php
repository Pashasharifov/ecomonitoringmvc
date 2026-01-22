<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MobileController;
use App\Http\Controllers\Api\DeliveryController;
Route::get('test', function () {
    return 'test';
});
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
    Route::get('driver/dashboard', [MobileController::class, 'dashboard']);
    Route::get('orders/{order}', [MobileController::class, 'showOrder']);

    Route::prefix('deliveries')->group(function () {
        Route::post('start-from-order/{order}', [DeliveryController::class, 'startFromOrder']);
        Route::post('stop-from-order/{order}', [DeliveryController::class, 'stopFromOrder']);
    });
    Route::post('orders/{order}/location/update', [DeliveryController::class, 'updateCurrentLocation']);
});
