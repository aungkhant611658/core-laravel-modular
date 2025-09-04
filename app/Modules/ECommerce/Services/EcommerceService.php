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
use App\Core\Services\ModuleCommunicationHub;

class ECommerceService implements ECommerceServiceInterface
{
    private $hub;

    public function __construct(ModuleCommunicationHub $hub)
    {
        $this->hub = $hub;
    }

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

        $order = $this->createOrderRecord($request, $user);
        $this->attachOrderItems($order, $request->items);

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
            'total_amount' => 'required|numeric',
            'shipping_address' => 'required|string',
            'items' => 'required|array',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0'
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
        $this->hub->notify(OrderCreated::class, [
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'total' => $order->total,
            'items' => $order->items->toArray()
        ]);
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
