<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::post('/auth/firebase/google', [FirebaseAuthController::class, 'handleGoogleLogin'])
        ->name('auth.firebase.google');
});

Route::post('/logout', [FirebaseAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
