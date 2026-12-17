<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::post('/auth/firebase/google', [FirebaseAuthController::class, 'handleGoogleLogin'])
        ->name('auth.firebase.google');
});

Route::post('/logout', [FirebaseAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
