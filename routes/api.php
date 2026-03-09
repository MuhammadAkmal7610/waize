<?php
use Illuminate\Support\Facades\Route;




use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\MissionController;
use App\Http\Controllers\Api\EarningController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\AlertController;
use App\Http\Controllers\Api\RouteController;
use App\Http\Controllers\Api\DriverPaymentController;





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


    //=====|| Mission Routes
    Route::get('missions', [MissionController::class, 'index']);        
    Route::get('missions/{id}', [MissionController::class, 'show']);   
    Route::post('missions/{id}/accept', [MissionController::class, 'accept']);
    Route::post('missions/{id}/start', [MissionController::class, 'start']);
    Route::post('missions/{id}/complete', [MissionController::class, 'complete']);
    Route::get('/drivers/missions', [MissionController::class, 'driverMissions']);


    //=====|| Earnings Routes
    Route::get('/drivers/earnings', [EarningController::class, 'index']);
    Route::get('/drivers/earnings/summary', [EarningController::class, 'summary']);
    Route::get('/earnings/{id}', [EarningController::class, 'show']);


    //=====|| Chat Message Routes
    Route::get('/missions/{id}/chat', [ChatController::class, 'getMissionChat']);
    Route::post('/missions/{id}/chat', [ChatController::class, 'sendMessage']);
    Route::get('/chat/history', [ChatController::class, 'chatHistory']);


    //=====|| Alert Routes
    Route::get('/drivers/alerts', [AlertController::class, 'index']); 
    Route::put('/drivers/alerts/{id}/read', [AlertController::class, 'markAsRead']); 
    Route::get('/drivers/alerts/unread-count', [AlertController::class, 'unreadCount']); 
    Route::delete('/drivers/alerts/{id}', [AlertController::class, 'destroy']); 


    //=====|| Route Routes
    Route::post('navigation/calculate', [RouteController::class, 'calculate']);
    Route::get('navigation/estimate', [RouteController::class, 'estimate']);


    //=====|| Route Routes
    Route::get('drivers/payments/methods', [DriverPaymentController::class, 'listMethods']);
    Route::post('drivers/payments/methods', [DriverPaymentController::class, 'addMethod']);
    Route::post('drivers/withdrawals', [DriverPaymentController::class, 'requestWithdrawal']);
    Route::get('drivers/transactions', [DriverPaymentController::class, 'transactionHistory']);
});