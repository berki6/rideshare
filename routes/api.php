<?php

use App\Http\Controllers\DriverController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TripController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::apiResource('driver', DriverController::class)->except(['edit', 'create']);
    Route::post('driver/{driver}/restore', [DriverController::class, 'restore']);
    Route::delete('driver/{driver}/force', [DriverController::class, 'forceDelete']);
    Route::apiResource('invoice', InvoiceController::class)->except(['edit', 'create']);
    Route::apiResource('trip', TripController::class)->except(['edit', 'create']);
});

// ->middleware('ability:create:driver')
// Route::group([
//     'middleware' => ['auth:sanctum', 'abilities:read:driver,read:invoice'],
//     'prefix' => 'v1'
// ], function () {
//     Route::apiResource('driver', DriverController::class);
//     Route::apiResource('driver', DriverController::class)->except(['destroy']);
//     Route::apiResource('driver', DriverController::class)->only(['index', 'show']);
//     Route::apiResource('invoice', InvoiceController::class);
// });

require __DIR__.'/auth.php';
