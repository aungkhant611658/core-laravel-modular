<?php

namespace App\Modules\Loyalty\Services;

use App\Core\Contracts\ModuleServiceInterface;
use App\Core\Events\ModuleEvent;
use App\Core\Events\SaleCompleted;
use App\Core\Events\OrderCreated;
use App\Modules\Loyalty\Models\LoyaltyPoint;

class LoyaltyService implements ModuleServiceInterface
{
    public function handleEvent(ModuleEvent $event)
    {
        if ($event instanceof SaleCompleted) {
            $this->awardPoints($event->data['customer_id'], $event->data['amount'], 'pos_sale', $event->data['sale_id']);
        } elseif ($event instanceof OrderCreated) {
            $this->awardPoints($event->data['customer_id'], $event->data['total'], 'ecommerce_order', $event->data['order_id']);
        }
    }

    public function awardPoints($customerId, $amount, $sourceType = 'manual', $sourceId = null)
    {
        $points = floor($amount / 10); // 1 point per $10

        if ($points > 0) {
            LoyaltyPoint::create([
                'customer_id' => $customerId,
                'points' => $points,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'description' => "Earned {$points} points from {$sourceType}"
            ]);
        }

        return $points;
    }

    public function getCustomerTier($customerId)
    {
        $totalPoints = LoyaltyPoint::where('customer_id', $customerId)->sum('points');

        if ($totalPoints >= 1000)
            return 'gold';
        if ($totalPoints >= 500)
            return 'silver';
        return 'bronze';
    }

    public function getCustomerPoints($customerId)
    {
        return LoyaltyPoint::where('customer_id', $customerId)->sum('points');
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
