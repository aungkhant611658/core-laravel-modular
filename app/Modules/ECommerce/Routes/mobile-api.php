<?php

use App\Modules\ECommerce\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ECommerce Module Mobile API Routes
|--------------------------------------------------------------------------
*/

// Order Routes
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
