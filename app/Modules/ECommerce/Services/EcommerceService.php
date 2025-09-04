<?php

namespace App\Modules\ECommerce\Services;

use App\Core\Events\ModuleEvent;
use App\Core\Events\OrderCreated;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Modules\ECommerce\Models\Order;
use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ECommerceService implements ECommerceServiceInterface
{
    public function handleEvent(ModuleEvent $event)
    {
        // Handle events from other modules if needed
    }

    public function getUserOrders(User $user)
    {
        return Order::where('user_id', $user->id)->with('items')->get();
    }

    public function createOrderFromRequest(Request $request)
    {
        $user = $request->user();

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

        return $order->load('items');
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
