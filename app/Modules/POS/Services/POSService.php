<?php

namespace App\Modules\POS\Services;

use App\Core\Events\ModuleEvent;
use App\Core\Events\SaleCompleted;
use App\Core\Services\ModuleCommunicationHub;
use App\Enums\PosPaymentStatus;
use App\Models\User;
use App\Modules\POS\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class POSService implements POSServiceInterface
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

    public function completeSale(Request $request)
    {
        $user = Auth::user();

        $this->validateSaleRequest($request);

        $sale = $this->createSaleRecord($request, $user);
        $this->attachSaleItems($sale, $request->items);

        $this->dispatchSaleCompletedEvent($sale);

        return $sale->load('items');
    }

    private function validateSaleRequest(Request $request): void
    {
        $request->validate([
            'total' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
        ]);
    }

    private function createSaleRecord(Request $request, User $user)
    {
        return Sale::create([
            'user_id' => $user->id,
            'total' => $request->total,
            'tax_amount' => $request->tax_amount,
            'payment_method' => $request->payment_method,
            'status' => PosPaymentStatus::SUCCESS,
        ]);
    }

    private function attachSaleItems(Sale $sale, array $items): void
    {
        foreach ($items as $itemData) {
            $sale->items()->create($itemData);
        }
    }

    private function dispatchSaleCompletedEvent(Sale $sale): void
    {
        $this->hub->notify(SaleCompleted::class, [
            'sale_id' => $sale->id,
            'user_id' => $sale->user_id,
            'total' => $sale->total,
            'items' => $sale->items->toArray()
        ]);
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
