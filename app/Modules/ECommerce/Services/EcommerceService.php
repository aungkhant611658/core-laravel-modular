<?php

namespace App\Modules\ECommerce\Services;

use App\Models\User;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use App\Core\Events\ModuleEvent;
use App\Core\Events\OrderCreated;
use App\Enums\OrderPaymentStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Modules\ECommerce\Models\Order;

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
        $user = Auth::user();

        $this->validateOrderRequest($request);

        $order = DB::transaction(function () use ($request, $user) {
            $order = $this->createOrderRecord($request, $user);
            $this->attachOrderItems($order, $request->items);
            return $order;
        });

        $this->dispatchOrderCreatedEvent($order);

        return $order->load('items');
    }

    /**
     * @param Request $request
     * @return void
     */
    private function validateOrderRequest(Request $request): void
    {
        $request->validate([
            'items' => 'required|array',
            'total_amount' => 'required|numeric',
            'shipping_address' => 'required|string'
        ]);
    }

    /**
     * @param Request $request
     * @param User $user
     * @return mixed
     */
    private function createOrderRecord(Request $request, User $user): mixed
    {
        return Order::create([
            'user_id' => $user->id,
            'total' => $request->total_amount,
            'status' => OrderStatus::PENDING,
            'shipping_address' => $request->shipping_address,
            'payment_status' => OrderPaymentStatus::PENDING
        ]);
    }

    /**
     * @param mixed $order
     * @param array $items
     * @return void
     */
    private function attachOrderItems(mixed $order, array $items): void
    {
        foreach ($items as $itemData) {
            $order->items()->create($itemData);
        }
    }

    /**
     * @param mixed $order
     * @return void
     */
    private function dispatchOrderCreatedEvent(mixed $order): void
    {
        event(new OrderCreated($order));
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
