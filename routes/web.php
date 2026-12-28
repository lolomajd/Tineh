<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/care', 'pages.care')->name('care');

Route::get('/products/category/{name}', [ProductController::class, 'category'])
    ->whereIn('name', array_keys(config('studio.categories')))
    ->name('products.category');

Route::pattern('product', '[0-9]+');

Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');
