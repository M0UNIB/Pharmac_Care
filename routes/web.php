<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\OrderManagementController;

Route::patch('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])
    ->whereNumber('id')->name('admin.orders.updateStatus');
// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('products.index');
})->middleware('auth')->name('dashboard');

// Public product routes
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{id}', [ProductController::class, 'show'])
    ->whereNumber('id')
    ->name('products.show');

// Public category routes
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index'); 

Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id')
    ->name('categories.show');

Route::get('/brands/{id}', [BrandController::class, 'show'])
    ->whereNumber('id')
    ->name('brands.show');

// Public brand routes
Route::get('/brands', [BrandController::class, 'index'])
    ->name('brands.index');

// Authenticated customer routes
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

    // Admin routes
    Route::middleware('admin')->group(function () {

        Route::get('/admin/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Product management
        Route::resource('products', ProductController::class)
            ->except(['index', 'show']);

        // Category management
        Route::resource('categories', CategoryController::class)
            ->except(['index', 'show']);

        // Brand management
        Route::resource('brands', BrandController::class)
            ->except(['index', 'show']);

        // Order management
        Route::get('/admin/orders', [OrderManagementController::class, 'index'])
            ->name('admin.orders.index');
    });
});

require __DIR__.'/auth.php';
