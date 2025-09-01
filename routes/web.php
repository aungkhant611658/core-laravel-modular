<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HealthController;
use App\Modules\POS\Controllers\SalesController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';

// Health check route
Route::get('/health/modules', [HealthController::class, 'checkModules']);

// POS Routes (if module exists)
if (class_exists('App\Modules\POS\Controllers\SalesController')) {
    Route::prefix('pos')->group(function () {
        Route::post('/sales', [SalesController::class, 'completeSale']);
        Route::get('/sales', [SalesController::class, 'index']);
    });
}

// E-commerce Routes (if module exists)
// if (class_exists('App\Modules\Ecommerce\Controllers\OrderController')) {
//     Route::prefix('ecommerce')->group(function () {
//         Route::post('/orders', [OrderController::class, 'store']);
//         Route::get('/orders', [OrderController::class, 'index']);
//     });
// }

// Loyalty Routes (if module exists)
// if (class_exists('App\Modules\Loyalty\Controllers\LoyaltyController')) {
//     Route::prefix('loyalty')->group(function () {
//         Route::get('/customer/{id}/points', [LoyaltyController::class, 'getCustomerPoints']);
//         Route::get('/customer/{id}/tier', [LoyaltyController::class, 'getCustomerTier']);
//     });
// }
