<?php

use App\Modules\POS\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| POS Module Mobile API Routes
|--------------------------------------------------------------------------
*/

Route::post('/sales', [SalesController::class, 'completeSale'])->name('sales.complete');
Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
