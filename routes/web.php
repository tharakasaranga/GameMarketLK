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
use App\Enums\PostStatusEnum;
use App\Models\AccountPost;
use Illuminate\Support\Facades\Response;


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


Route::get('/sitemap.xml', function () {
    $posts = AccountPost::where('status', PostStatusEnum::ACTIVE->value)
        ->latest('updated_at')
        ->get(['id', 'updated_at']);

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    $staticPages = [
        ['url' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
        ['url' => url('/terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ['url' => url('/privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ['url' => url('/disclaimer'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ['url' => url('/contact'), 'priority' => '0.5', 'changefreq' => 'monthly'],
    ];

    foreach ($staticPages as $page) {
        $xml .= '<url>';
        $xml .= '<loc>' . htmlspecialchars($page['url']) . '</loc>';
        $xml .= '<changefreq>' . $page['changefreq'] . '</changefreq>';
        $xml .= '<priority>' . $page['priority'] . '</priority>';
        $xml .= '</url>';
    }

    foreach ($posts as $post) {
        $xml .= '<url>';
        $xml .= '<loc>' . htmlspecialchars(url('/posts/' . $post->id)) . '</loc>';
        $xml .= '<lastmod>' . $post->updated_at->toAtomString() . '</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return Response::make($xml, 200, ['Content-Type' => 'application/xml']);
});

Route::get('/robots.txt', function () {
    $content = "User-agent: *\n"
        . "Allow: /\n"
        . "Disallow: /admin\n"
        . "Disallow: /my-posts\n"
        . "Disallow: /wallet\n"
        . "Disallow: /login\n"
        . "Disallow: /register\n\n"
        . "Sitemap: https://lkgamemarket.kozow.com/sitemap.xml\n";

    return Response::make($content, 200, ['Content-Type' => 'text/plain']);
});