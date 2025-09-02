<?php

use App\Modules\ECommerce\Controllers\TestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| E-Commerce Module Mobile API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your E-Commerce module.
| The 'bootstrap/app.php' file automatically prefixes these routes with the module name.
|
*/

Route::get('/status', [TestController::class, 'test'])->name('status');
