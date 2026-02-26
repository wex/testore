<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;

/**
 * @todo implement frontpage controller
 */
Route::get('/', function () {
    return view('frontpage');
})->name('frontpage');

/**
 * Checkout routes
 */
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::get('/checkout/pay/{orderUuid}/{invoiceUuid}', [PaymentController::class, 'start'])->name('payment.start');
Route::get('/checkout/thanks/{orderUuid}/{invoiceUuid}', [PaymentController::class, 'view'])->name('payment.thanks');

/**
 * Payment routes
 */
Route::any('/payment/{gateway}/callback/{status}', [PaymentController::class, 'callback'])->name('payment.callback');

/**
 * Cart routes
 */
Route::get('/cart', [CartController::class, 'show'])->name('cart');

/**
 * Product routes
 */
Route::get('/p/{sku}/{uri}', [ProductController::class, 'redirect'])->name('product.redirect');
Route::get('/c/{slug}/p/{sku}/{uri}', [ProductController::class, 'show'])->name('product');

/**
 * Category routes
 */
Route::get('/c/{slug}', [CategoryController::class, 'show'])->name('category');

