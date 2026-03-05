<?php
use Illuminate\Support\Facades\Route;




use App\Http\Controllers\Api\AuthenticationController;





Route::prefix('auth')->group(function () {

    Route::post('register', [AuthenticationController::class, 'register']);
    Route::post('login', [AuthenticationController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('profile', [AuthenticationController::class, 'profile']);
        Route::post('logout', [AuthenticationController::class, 'logout']);
    });

});




Route::get('/', function () {
    return "API Working";
});

