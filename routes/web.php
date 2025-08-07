<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// ['auth:sanctum']
Route::group([], function () {
    //  Route::get('/login', function(){
//     return response()->json(['message' => 'Welcome to the API!']);
//  })->name('login');
// routes/web.php

    Route::post('/login', [AuthController::class, 'login'])->name('login');
    // Route::get('/login', function () {
    //     return response()->json(['csrf_token' => csrf_token(), 'message' => 'Welcome to the API!']);
    // });
});
