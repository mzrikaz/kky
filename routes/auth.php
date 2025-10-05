<?php

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;




Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')
        ->name('register');

    Route::post('/register', RegisterController::class);

    Route::view('/login', 'auth.login')
        ->name('login');
});
