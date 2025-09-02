<?php

namespace App\Modules\ECommerce\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class TestController extends Controller
{
    /**
     * Check if the module is alive.
     */
    public function test(): JsonResponse
    {
        return response()->json([
            'message' => 'E-Commerce module is running correctly!',
            'module' => 'ECommerce',
        ]);
    }
}
