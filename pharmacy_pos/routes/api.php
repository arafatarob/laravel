<?php

use App\Http\Controllers\POS\CartController;
use App\Http\Controllers\POS\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth:web', 'role:Super Admin|Branch Manager|Pharmacist|Cashier', 'active.branch'])
    ->prefix('pos')->name('api.pos.')->group(function () {
        Route::get('/medicines', [CartController::class, 'search'])->name('medicines');
        Route::get('/medicines/{medicine}/batches', [CartController::class, 'batches'])->name('medicine.batches');
        Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
        Route::post('/cart/items', [CartController::class, 'add'])->name('cart.add');
        Route::put('/cart/items', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/items', [CartController::class, 'remove'])->name('cart.remove');
        Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
        Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:30,1')->name('checkout');
    });
