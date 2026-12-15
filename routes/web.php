<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - sellorax
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/buy-product', [ProductController::class, 'buyProduct'])->name('buy-product');
Route::get('/buy-product/{type}/{id}', [ProductController::class, 'showBuyProduct'])
    ->whereIn('type', ['clearance', 'second_hand'])
    ->whereNumber('id')
    ->name('buy-product.show');
Route::get('/sell-scrap', [ProductController::class, 'sellScrap'])->name('sell-scrap');
Route::get('/sell-scrap/{slug}', [ProductController::class, 'showScrapProduct'])->name('product-show');
Route::get('/product/{slug}', [ProductController::class, 'showScrapProduct'])->name('product-show.alias');
Route::post('/scrap-request/submit', [ProductController::class, 'submitScrapRequest'])->name('scrap-request.submit');
Route::get('/service-request', [ServiceController::class, 'index'])->name('service-request');
Route::post('/service-request/submit', [ServiceController::class, 'store'])->name('service-request.submit');

// Dynamic Cart & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');
Route::match(['get', 'post'], '/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');

// Authentication (Email OTP Login & Email OTP Registration)
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/api/auth/login-send-otp', [AuthController::class, 'loginSendOtp'])->name('auth.login-send-otp');
Route::post('/api/auth/login-verify-otp', [AuthController::class, 'loginVerifyOtp'])->name('auth.login-verify-otp');
Route::post('/api/auth/send-otp', [AuthController::class, 'sendOtp'])->name('auth.send-otp');
Route::post('/api/auth/verify-otp', [AuthController::class, 'verifyOtp'])->name('auth.verify-otp');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('auth.logout');

// User Profile & Activity Portals (3 dedicated pages: Buy, Sell, Service)
Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'profile'])->name('profile');
Route::post('/profile/update', [\App\Http\Controllers\ProfileController::class, 'updateProfile'])->name('profile.update');
Route::get('/api/profile/check-address', [\App\Http\Controllers\ProfileController::class, 'checkAddress'])->name('profile.check-address');
Route::get('/purchase-history', [\App\Http\Controllers\ProfileController::class, 'purchaseHistory'])->name('purchase-history');
Route::get('/my-orders', [\App\Http\Controllers\ProfileController::class, 'purchaseHistory'])->name('my-orders');
Route::get('/my-scrap-requests', [\App\Http\Controllers\ProfileController::class, 'myScrapRequests'])->name('my-scrap-requests');
Route::get('/my-service-requests', [\App\Http\Controllers\ProfileController::class, 'myServiceRequests'])->name('my-service-requests');

// Core Information Pages
Route::get('/about-us', [PageController::class, 'about'])->name('about-us');
Route::get('/contact-us', [PageController::class, 'contact'])->name('contact-us');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// Compliance & Policies
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/scrap-recycling-policy', [PageController::class, 'scrapPolicy'])->name('scrap-policy');
Route::get('/refund-and-cancellation', [PageController::class, 'refundPolicy'])->name('refund-policy');
Route::get('/warranty-policy', [PageController::class, 'warrantyPolicy'])->name('warranty-policy');
