<?php

use App\Http\Controllers\Auth\AuthenticationController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['guest']], function () {
    Route::get('login', [AuthenticationController::class, 'create'])->name('auth.login.form');
    Route::post('login', [AuthenticationController::class, 'store'])->name('auth.login.attempt');
});

Route::group(['middleware' => ['auth']], function () {
    Route::get('logout', [AuthenticationController::class, 'destroy'])->name('logout');
});
