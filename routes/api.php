<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\OrdersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public Auth Routes - Driver Only
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'driverLogin']);
});

// Protected Routes - Driver
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('driver')->controller(DriverController::class)->group(function () {
        Route::post('profile', 'updateProfile');
        Route::post('track_location', 'TrackLocation');

    });
    Route::prefix('order')->controller(OrdersController::class)->group(function () {
        Route::get('orders', 'getOrders');
        Route::get('moving_orders', 'getMovingOrders');
        Route::post('update_order', 'UpdateOrder');
        Route::post('upload_picked_receite', 'UploadPickedImage');
        Route::post('upload_delivered_receite', 'UploadDeliveredImage');
        Route::post('add_note', 'AddNote');
        Route::post('delete_note', 'DeleteNote');
    });
    Route::prefix('auth')->controller(AuthController::class)->group(function () {
        Route::post('logout', 'driverLogout');
        Route::get('verify', 'verifyToken');
    });
});
