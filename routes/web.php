<?php

use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

use function Termwind\render;

Route::view('/', 'pages.auth.login')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [StorefrontController::class, 'render'])
        ->name('dashboard');
    Route::view('/store-proper', 'store-proper')->name('store-proper');
});

require __DIR__ . '/settings.php';
