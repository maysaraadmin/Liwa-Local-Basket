<?php

use App\Http\Controllers\BasketController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\DashboardController;
use App\Http\Controllers\Customer\LocationController;
use App\Http\Controllers\Customer\PasswordResetController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OrderConfirmationController;
use App\Http\Controllers\PaymentCancelController;
use App\Http\Controllers\PaymentSuccessController;
use App\Http\Controllers\QrRedirectController;
use App\Http\Controllers\ReorderController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');

Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login')->middleware('throttle:5,1');
Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:5,1');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register')->middleware('throttle:5,1');
Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

Route::middleware('throttle:5,1')->group(function () {
    Route::get('/password/reset', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/password/email', [PasswordResetController::class, 'send'])->name('password.email');
    Route::get('/password/reset/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/password/reset', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware('auth:customer')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::get('/locations', [LocationController::class, 'index'])->name('locations');
    Route::post('/locations/{location}/preferred', [LocationController::class, 'setPreferred'])->name('locations.preferred');
});
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalog/category/{slug}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/producers', [CatalogController::class, 'producers'])->name('catalog.producers');
Route::get('/catalog/{producer}', [CatalogController::class, 'producer'])->name('catalog.producer');
Route::get('/qr/{slug}', [QrRedirectController::class, 'show'])->name('qr');

Route::get('/reorder/{slug}', [ReorderController::class, 'show'])->name('reorder');
Route::post('/reorder/{slug}/opt-out', [ReorderController::class, 'optOut'])
    ->middleware('throttle:5,1')
    ->name('reorder.opt-out');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

Route::get('/basket', [BasketController::class, 'index'])->name('basket');
Route::post('/basket', [BasketController::class, 'add'])->name('basket.add');
Route::post('/basket/discount', [BasketController::class, 'applyDiscount'])->name('basket.discount');
Route::post('/basket/discount/remove', [BasketController::class, 'removeDiscount'])->name('basket.discount.remove');
Route::patch('/basket/{key}', [BasketController::class, 'update'])->name('basket.update');
Route::delete('/basket/{key}', [BasketController::class, 'destroy'])->name('basket.remove');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('checkout.store');

Route::get('/orders/{reference}', [OrderConfirmationController::class, 'show'])->name('orders.show');

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

Route::get('/checkout/payment/success', PaymentSuccessController::class)->name('payment.success');

Route::get('/checkout/payment/cancel', PaymentCancelController::class)->name('payment.cancel');

Route::get('/locale/{code}', LocaleController::class)->name('locale');
