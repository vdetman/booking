<?php

use App\Http\Api\Controllers\BookingsController;
use App\Http\Api\Controllers\GuidesController;
use Illuminate\Support\Facades\Route;

Route::prefix('guides')->group(static function () {
    Route::get('/', [GuidesController::class, 'getList']);
});

Route::prefix('bookings')->group(static function () {
    Route::get('/', [BookingsController::class, 'getList']);
    Route::post('/', [BookingsController::class, 'create']);
});
