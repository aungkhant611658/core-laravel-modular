<?php

namespace App\Modules\ECommerce\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function index(): JsonResponse
    {
        // Logic to list orders will be implemented here
        return response()->json(['message' => 'Listing all orders', 'module' => 'ECommerce']);
    }

    public function store(): JsonResponse
    {
        // Logic to create an order will be implemented here
        return response()->json(['message' => 'Order created successfully', 'module' => 'ECommerce']);
    }
}