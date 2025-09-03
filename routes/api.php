<?php

use App\Enums\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Core\Services\ModuleCommunicationHub;
use App\Http\Controllers\Auth\LoginController;

Route::post('/login', [LoginController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', function (Request $request) {
        return Auth::user();
    });

    Route::get('/points', function () {
        $user = Auth::user();
        $points = app(ModuleCommunicationHub::class)->request(Module::LOYALTY->value, 'getUserPoints', [$user->id], 0);

        return response()->json(['points' => (int) $points]);
    });
});
