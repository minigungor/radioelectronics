<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;


Route::get('/', [ShopController::class, 'index'])
    ->name('shop.index');

Route::get('/product/{product}', [ShopController::class, 'show'])
    ->name('shop.show');


Route::middleware('auth')->group(function () {

    Route::post(
        '/reviews/{product}',
        [ReviewController::class, 'store']
    )->name('reviews.store');

});


Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::post('/cart/remove/{product}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::post('/cart/update/{product}', [CartController::class, 'update'])
    ->name('cart.update');


Route::middleware('auth')->group(function () {

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

});

Route::post(
    '/cart/update/{product}',
    [CartController::class, 'update']
)->name('cart.update');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/my-orders', function () {

        $orders = auth()
            ->user()
            ->orders()
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));

    })->name('orders.index');

});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('products', ProductController::class);

        Route::resource('categories', CategoryController::class);

        Route::get('/orders', [AdminOrderController::class, 'index'])
            ->name('admin.orders.index');

        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
            ->name('admin.orders.show');

        Route::put('/orders/{order}', [AdminOrderController::class, 'update'])
            ->name('admin.orders.update');

    });

require __DIR__.'/auth.php';