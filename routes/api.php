<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\AuthController;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::get('register', [AuthController::class, 'register'])->name('customer-register');
        Route::get('login', [AuthController::class, 'login'])->name('customer-login');
        Route::get('logout', [AuthController::class, 'logout'])->name('customer-logout');
    });
});
