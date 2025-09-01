<?php

namespace App\Modules\ECommerce\Services;

use App\Core\Contracts\ModuleServiceInterface;
use App\Core\Events\ModuleEvent;
use App\Core\Events\OrderCreated;
use App\Core\Events\InventoryUpdated;
use App\Core\Services\ModuleCommunicationHub;
use App\Modules\ECommerce\Models\Order;
use App\Modules\ECommerce\Models\OrderItem;

class EcommerceService implements ModuleServiceInterface
{
    private $hub;

    public function __construct(ModuleCommunicationHub $hub)
    {
        $this->hub = $hub;
    }

    public function createOrder($orderData)
    {
        $order = Order::create([
            'customer_id' => $orderData['customer_id'],
            'total' => $orderData['total'],
            'status' => 'pending',
            'shipping_address' => $orderData['shipping_address'],
            'payment_status' => 'pending'
        ]);

        foreach ($orderData['items'] as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'total_price' => $item['quantity'] * $item['price']
            ]);
        }

        // Notify other modules
        $this->hub->notify(OrderCreated::class, [
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'total' => $order->total,
            'items' => $order->items->toArray()
        ]);

        return $order->load('items');
    }

    public function updateInventory($productId, $quantity)
    {
        // Update ecommerce inventory

        // Notify POS module
        $this->hub->notify(InventoryUpdated::class, [
            'product_id' => $productId,
            'new_quantity' => $quantity,
            'source' => 'ecommerce'
        ]);
    }

    public function handleEvent(ModuleEvent $event)
    {
        // Handle events from other modules if needed
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
