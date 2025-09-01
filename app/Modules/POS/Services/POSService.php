<?php

namespace App\Modules\POS\Services;

use App\Core\Contracts\ModuleServiceInterface;
use App\Core\Events\ModuleEvent;
use App\Core\Events\SaleCompleted;
use App\Core\Events\InventoryUpdated;
use App\Core\Services\ModuleCommunicationHub;
use App\Modules\POS\Models\Sale;
use App\Modules\POS\Models\SaleItem;

class POSService implements ModuleServiceInterface
{
    private $hub;

    public function __construct(ModuleCommunicationHub $hub)
    {
        $this->hub = $hub;
    }

    public function completeSale($saleData)
    {
        // 1. Create sale record
        $sale = $this->createSale($saleData);

        // 2. Update inventory
        $this->updateInventory($sale);

        // 3. Notify other modules
        $this->hub->notify(SaleCompleted::class, [
            'sale_id' => $sale->id,
            'customer_id' => $sale->customer_id,
            'amount' => $sale->total,
            'items' => $sale->items->toArray()
        ]);

        // 4. Get customer loyalty info if available
        $loyaltyInfo = $this->hub->request('loyalty', 'getCustomerTier', [$sale->customer_id]);

        return [
            'sale' => $sale,
            'customer_tier' => $loyaltyInfo
        ];
    }

    private function createSale($saleData)
    {
        $sale = Sale::create([
            'customer_id' => $saleData['customer_id'],
            'total' => $saleData['total'],
            'tax_amount' => $saleData['tax_amount'] ?? 0,
            'payment_method' => $saleData['payment_method'],
            'status' => 'completed'
        ]);

        // Create sale items
        foreach ($saleData['items'] as $item) {
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'total_price' => $item['quantity'] * $item['price']
            ]);
        }

        return $sale->load('items');
    }

    private function updateInventory($sale)
    {
        // POS inventory logic here
        foreach ($sale->items as $item) {
            // Update stock levels
        }
    }

    public function handleEvent(ModuleEvent $event)
    {
        if ($event instanceof InventoryUpdated) {
            $this->syncInventory($event->data);
        }
    }

    private function syncInventory($inventoryData)
    {
        // Sync POS inventory with ecommerce changes
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
