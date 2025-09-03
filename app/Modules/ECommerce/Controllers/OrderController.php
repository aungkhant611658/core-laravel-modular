<?php

namespace App\Modules\ECommerce\Controllers;

use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Modules\ECommerce\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Core\Events\OrderCreated;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->with('items')->get();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'items' => 'required|array',
            'total_amount' => 'required|numeric',
            'shipping_address' => 'required|string'
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'total' => $request->total_amount,
            'status' => OrderStatus::PENDING,
            'shipping_address' => $request->shipping_address,
            'payment_status' => OrderPaymentStatus::PENDING
        ]);

        // Assuming 'items' is an array of item data
        foreach ($request->items as $itemData) {
            $order->items()->create($itemData);
        }

        // Dispatch the event
        event(new OrderCreated($order));

        return response()->json($order->load('items'), 201);
    }
}
