<?php

use App\Enums\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Core\Services\ModuleCommunicationHub;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;

Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [UserController::class, 'profile']);

    Route::get('/points', [UserController::class, 'points']);
});
