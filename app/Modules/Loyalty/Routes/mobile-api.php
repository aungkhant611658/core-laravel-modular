<?php

use App\Modules\Loyalty\Controllers\LoyaltyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Loyalty Module Mobile API Routes
|--------------------------------------------------------------------------
*/

Route::get('/customer/{id}/points', [LoyaltyController::class, 'getCustomerPoints'])->name('customer.points');
Route::get('/customer/{id}/tier', [LoyaltyController::class, 'getCustomerTier'])->name('customer.tier');
