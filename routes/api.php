<?php

use App\Http\Controllers\DriverController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ->middleware('ability:create:driver')
Route::group([
    'middleware' => ['auth:sanctum', 'abilities:read:driver,read:invoice' ],
    'prefix' => 'v1'
], function () {
    Route::apiResource('driver', DriverController::class);
    Route::apiResource('invoice', InvoiceController::class);
});