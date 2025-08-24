<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

// ['auth:sanctum']
Route::group([], function () {
    //  Route::get('/login', function(){
    //     return response()->json(['message' => 'Welcome to the API!']);
    //  })->name('login');
    // routes/web.php

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login/verify', [AuthController::class, 'verify']);
    // Route::get('/login', function () {
    //     return response()->json(['csrf_token' => csrf_token(), 'message' => 'Welcome to the API!']);
    // });
});
