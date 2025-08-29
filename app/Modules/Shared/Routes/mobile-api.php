<?php

use App\Modules\Shared\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/products', 'controller' => ProductController::class], function () {
    Route::get('/', 'index');
});
