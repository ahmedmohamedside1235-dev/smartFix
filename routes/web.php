<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::name('auth.')->middleware('guest:admin')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/', [LoginController::class, 'login'])->name('login.submit');
});

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('', [AdminController::class, 'index'])->name('profile');

    Route::post('/editInfo', [AdminController::class, 'editInfo'])->name('editInfo');
    Route::post('/editPassword', [AdminController::class, 'editPassword'])->name('editPassword');
    Route::post('/getPaginationData', [AdminController::class, 'getPaginationData']);
    Route::post('/getDataItem', [AdminController::class, 'getDataItem']);
    Route::post('/toggleBanUser', [AdminController::class, 'toggleBanUser']);
    Route::post('/approvedFixer', [AdminController::class, 'approvedFixer']);

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

    Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
});
