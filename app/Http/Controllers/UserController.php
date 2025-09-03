<?php

namespace App\Http\Controllers;

use App\Enums\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Core\Services\ModuleCommunicationHub;

class UserController extends Controller
{
    public function profile(Request $request)
    {
        return Auth::user();
    }

    public function points()
    {
        $user = Auth::user();
        $points = app(ModuleCommunicationHub::class)->request(Module::LOYALTY->value, 'getUserPoints', [$user->id], 0);

        return response()->json(['points' => (int) $points]);
    }
}
