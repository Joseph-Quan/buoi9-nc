<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── Routes độc lập ─────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// ─── Route Group với prefix /shop ───────────────────────────
Route::prefix('shop')->name('shop.')->group(function () {

    Route::get('/products', function () {
        return view('shop.products');
    })->name('products');
    // → URI: /shop/products  |  Tên: shop.products

    Route::get('/cart', function () {
        return view('shop.cart');
    })->name('cart');
    // → URI: /shop/cart  |  Tên: shop.cart

});

Route::resource('articles', ArticleController::class);

// ─── Posts Routes (Ordered to avoid wildcard conflicts) ────
// 1. Public list route
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// 2. Protected routes (require auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/posts/trashed', [PostController::class, 'trashed'])->name('posts.trashed');
    Route::patch('/posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');

    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::patch('/posts/{post}', [PostController::class, 'update']); // Support patch for resource compatibility
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

// 3. Public details route (wildcard must be last!)
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Profile & Dashboard Routes (Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
