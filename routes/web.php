<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CheckoutController;

Route::get('/', [StoreController::class, 'index'])->name('store.index');
Route::post('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::get('/success', [StoreController::class, 'success'])->name('store.success');
