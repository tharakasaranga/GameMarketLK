<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\MarketplaceBrowser;
use App\Livewire\PostDetail;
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

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'si', 'ta'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');


Route::get('/', MarketplaceBrowser::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/my-posts', MyPosts::class)->name('user.posts');
    Route::get('/wallet', WalletTopUp::class)->name('user.wallet');
    Route::get('/admin', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/posts/{post}', PostDetail::class)->name('posts.show');
});


Route::view('/terms', 'pages.terms')->name('pages.terms');
Route::view('/privacy', 'pages.privacy')->name('pages.privacy');
Route::view('/disclaimer', 'pages.disclaimer')->name('pages.disclaimer');
Route::view('/contact', 'pages.contact')->name('pages.contact');
