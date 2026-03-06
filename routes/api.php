<?php
use Illuminate\Support\Facades\Route;




use App\Http\Controllers\Api\AuthenticationController;





Route::prefix('drivers')->group(function () {

    Route::post('register', [AuthenticationController::class, 'register']);
    Route::post('login', [AuthenticationController::class, 'login']);

    Route::middleware('jwt.auth')->group(function () {
        Route::get('profile', [AuthenticationController::class, 'profile']);
        Route::put('profile', [AuthenticationController::class, 'update']);
        Route::post('profile/image', [AuthenticationController::class, 'image']);


        Route::post('logout', [AuthenticationController::class, 'logout']);
    });

});