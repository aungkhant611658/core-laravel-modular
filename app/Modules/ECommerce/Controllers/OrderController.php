<?php

namespace App\Modules\Ecommerce\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\ECommerce\Models\Order;
use App\Modules\Ecommerce\Services\ECommerceService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private $ecommerceService;

    public function __construct(ECommerceService $ecommerceService)
    {
        $this->ecommerceService = $ecommerceService;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'total' => 'required|numeric|min:0',
            'shipping_address' => 'required|array',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0'
        ]);

        $order = $this->ecommerceService->createOrder($validated);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    public function index()
    {
        $orders = Order::with(['customer', 'items'])->latest()->paginate(15);

        return response()->json($orders);
    }
}
