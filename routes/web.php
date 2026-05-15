<?php

use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\StoreProperController;
use Illuminate\Support\Facades\Route;

use function Termwind\render;

Route::view('/', 'pages.auth.login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [StorefrontController::class, 'render'])
        ->name('dashboard');
    Route::get('/store', [StoreProperController::class, 'render'])->name('store-proper');
    Route::get('/products-{product_id}', [ShowcaseController::class, 'render']);
    Route::view('/seller/form', 'sell-product')->name('sell-form');
    Route::get('/seller/form/{product}', function (\App\Models\Product $product) {
        return view('sell-product', ['product' => $product]);
    })->name('edit-product');
    Route::view('/checkout', 'checkout-view')->name('checkout-view');
    Route::view('/seller/product-listings', 'seller-product-listings')->middleware('role:seller')->name('seller-product-listings');
    Route::view('/order-history', 'order-history')->name('order-history');
});

require __DIR__ . '/settings.php';
