<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\User\client\ClientController;
use App\Http\Controllers\Api\User\fixer\FixerController;
use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('/auth')->group(function () {
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/register', [RegisterController::class, 'register'])->middleware('guest:fixer,client');
    Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth:fixer,client');
});


Route::prefix('/user')->middleware('auth:fixer,client')->controller(UserController::class)->group(function () {
    Route::post('/getInfo', 'getInfo');
    Route::post('/editInfo', 'editInfo');
});

Route::prefix('/client')->middleware('auth:client')->controller(ClientController::class)->group(function () {
    Route::post('/getData', 'getData');
    Route::post('/toggleFavoriteFixer', 'toggleFavoriteFixer');
    Route::post('/chargeWallet', 'chargeWallet');
    Route::post('/orderFixer', 'orderFixer');
    Route::post('/refusedOrder', 'refusedOrder');
    Route::post('/acceptOrder', 'acceptOrder');
    Route::post('/finishOrder', 'finishOrder');
    Route::post('/getMessages', 'getMessages');
    Route::post('/sendMessage', 'sendMessage');
});

Route::prefix('/fixer')->middleware('auth:fixer')->controller(FixerController::class)->group(function () {
    Route::post('/getData', 'getData');
    Route::post('/getClientById', 'getClientById');
    Route::post('/reviewingOrder', 'reviewingOrder');
    Route::post('/pricedOrder', 'pricedOrder');
    Route::post('/getMessages', 'getMessages');
    Route::post('/sendMessage', 'sendMessage');
});
