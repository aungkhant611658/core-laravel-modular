<?php

use App\Modules\Loyalty\Controllers\LoyaltyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Loyalty Module Mobile API Routes
|--------------------------------------------------------------------------
*/

Route::get('/user/{id}/points', [LoyaltyController::class, 'getUserPoints'])->name('user.points');
Route::get('/user/{id}/tier', [LoyaltyController::class, 'getUserTier'])->name('user.tier');
