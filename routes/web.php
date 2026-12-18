<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\MarketplaceBrowser;
use App\Livewire\User\MyPosts;
use App\Livewire\User\WalletTopUp;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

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

// Language switcher route
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'si', 'ta'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// Home page (Marketplace Browser)
Route::get('/', MarketplaceBrowser::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/my-posts', MyPosts::class)->name('user.posts');
});

Route::middleware('auth')->group(function () {
    Route::get('/my-posts', MyPosts::class)->name('user.posts');
    Route::get('/wallet', WalletTopUp::class)->name('user.wallet');
});
