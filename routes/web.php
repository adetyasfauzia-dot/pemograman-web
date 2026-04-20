<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Group untuk halaman pages
Route::prefix('pages')->group(function () {

    Route::view('/home', 'pages.home');
    Route::view('/about', 'pages.about');
    Route::view('/contact', 'pages.contact');
    Route::view('/login', 'pages.login');
    Route::view('/register', 'pages.register');
    Route::view('/dashboard', 'pages.dashboard');

});

// Product pakai controller (tetap)
Route::get('/product', [ProductController::class, 'index']);

Route::redirect('/', '/pages/home');