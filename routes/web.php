<?php

use App\Http\Controllers\BasketController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('products.show');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');

Route::get('/basket', [BasketController::class, 'index'])->name('basket.index');
Route::post('/basket', [BasketController::class, 'store'])->name('basket.store');
Route::patch('/basket/{product}', [BasketController::class, 'update'])->name('basket.update');
Route::delete('/basket/{product}', [BasketController::class, 'destroy'])->name('basket.destroy');
Route::delete('/basket', [BasketController::class, 'clear'])->name('basket.clear');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/confirmation/{order:order_reference}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
