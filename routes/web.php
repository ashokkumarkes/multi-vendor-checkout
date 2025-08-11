<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Admin\OrderController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::get('/product-list', [ProductController::class,'index'])->name('product-list');
Route::get('/product-details', [ProductController::class,'productDetails'])->name('product_details');
Route::get('/cart-list', [CartController::class, 'index'])->name('cart_list');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/process', [CheckoutController::class, 'processCheckout'])->name('checkout_process');

Route::middleware(['auth', 'verified','can:adminOrSeller'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard',[
            'auth' => [
                'user' => auth()->user(),
            ],
        ]);
    })->name('dashboard');

    Route::resource('users',UserController::class)->middleware('can:isAdmin');
    Route::resource('roles', RoleController::class)->middleware('can:isAdmin');
    Route::resource('orders', OrderController::class)->middleware('can:adminOrSeller');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
