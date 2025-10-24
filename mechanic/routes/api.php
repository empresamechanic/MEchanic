<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\EmergencyCallController;
use App\Http\Controllers\MechanicController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Chat routes
Route::middleware('auth')->group(function () {
    Route::get('/mechanics', [ChatController::class, 'getMechanics']);
    Route::get('/clients', [ChatController::class, 'getClients']);
    Route::get('/messages/{mechanicId}', [ChatController::class, 'getMessages']);
    Route::post('/messages', [ChatController::class, 'sendMessage']);
    Route::get('/mechanic/{mechanicId}', [ChatController::class, 'getMechanicProfile']);
    Route::post('/rate-mechanic', [ChatController::class, 'rateMechanic']);
});

// Emergency calls
Route::middleware('auth')->group(function () {
    Route::post('/emergency-call', [EmergencyCallController::class, 'create']);
    Route::get('/my-calls', [EmergencyCallController::class, 'getMyCalls']);
    Route::get('/emergency-calls', [EmergencyCallController::class, 'getEmergencyCalls']);
    Route::post('/accept-call/{id}', [EmergencyCallController::class, 'acceptCall']);
    Route::get('/emergency-call/{id}', [EmergencyCallController::class, 'getCall']);
    Route::post('/complete-call', [EmergencyCallController::class, 'completeCall']);
    Route::post('/rate-call', [EmergencyCallController::class, 'rateCall']);
});

// Mechanic services
Route::middleware('auth')->group(function () {
    Route::get('/mechanic/services', [MechanicController::class, 'getServices']);
    Route::get('/mechanic-services', [MechanicController::class, 'getServices']);
    Route::post('/mechanic-services', [MechanicController::class, 'createService']);
    Route::put('/mechanic-services/{id}', [MechanicController::class, 'updateService']);
    Route::delete('/mechanic-services/{id}', [MechanicController::class, 'deleteService']);

    Route::get('/earnings', [MechanicController::class, 'getEarnings']);
    Route::get('/mechanic-rating', [MechanicController::class, 'getRating']);
    Route::get('/chat-messages/{clientId}', [MechanicController::class, 'getChatMessages']);
    Route::post('/chat-messages', [MechanicController::class, 'sendChatMessage']);
    Route::post('/mechanic/service/update', [MechanicController::class, 'updateService']);
    Route::post('/mechanic/add-to-cart', [MechanicController::class, 'addToClientCart']);
    Route::get('/mechanic/accepted-clients', [MechanicController::class, 'getAcceptedClients']);
    Route::get('/client-profile/{id}', [MechanicController::class, 'getClientProfile']);
    Route::get('/client-cart/{id}', [MechanicController::class, 'getClientCart']);
});

// Cart routes
Route::middleware('auth')->group(function () {
    Route::get('/cart', [\App\Http\Controllers\CartController::class, 'getCart']);
    Route::get('/cart/count', [\App\Http\Controllers\CartController::class, 'getCartCount']);
});