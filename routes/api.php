<?php
use Illuminate\Support\Facades\Route;




use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\MissionController;





Route::prefix('drivers')->group(function () {

    Route::post('register', [AuthenticationController::class, 'register']);
    Route::post('login', [AuthenticationController::class, 'login']);

    Route::middleware('jwt.auth')->group(function () {

        //=====|| Profile Routes
        Route::get('profile', [AuthenticationController::class, 'profile']);
        Route::put('profile', [AuthenticationController::class, 'update']);
        Route::post('profile/image', [AuthenticationController::class, 'image']);
        Route::post('logout', [AuthenticationController::class, 'logout']);
    });
});



Route::middleware('auth:api')->group(function () {
    Route::get('missions', [MissionController::class, 'index']);        
    Route::get('missions/{id}', [MissionController::class, 'show']);   
    Route::post('missions/{id}/accept', [MissionController::class, 'accept']);
    Route::post('missions/{id}/start', [MissionController::class, 'start']);
});









//=====|| Mission Routes
// Route::get('missions', [MissionController::class, 'index']);        
// Route::get('missions/{id}', [MissionController::class, 'show']);   
// Route::post('/missions/{id}/accept', [MissionController::class, 'accept']);
 
// Route::post('missions', [MissionController::class, 'store']);       
// Route::put('missions/{id}', [MissionController::class, 'update']);  
// Route::delete('missions/{id}', [MissionController::class, 'destroy']);