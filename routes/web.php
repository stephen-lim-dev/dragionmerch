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
    Route::view('/checkout', 'checkout-view')->name('checkout-view');
});

require __DIR__ . '/settings.php';
