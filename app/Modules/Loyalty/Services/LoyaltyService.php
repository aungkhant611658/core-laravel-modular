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
            $this->awardPoints($event->data['user_id'], $event->data['amount'], 'pos_sale', $event->data['sale_id']);
        } elseif ($event instanceof OrderCreated) {
            $this->awardPoints($event->data['user_id'], $event->data['total'], 'ecommerce_order', $event->data['order_id']);
        }
    }

    public function awardPoints($userId, $amount, $sourceType = 'manual', $sourceId = null)
    {
        $points = floor($amount / 10); // 1 point per $10

        if ($points > 0) {
            LoyaltyPoint::create([
                'user_id' => $userId,
                'points' => $points,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'description' => "Earned {$points} points from {$sourceType}"
            ]);
        }

        return $points;
    }

    public function getUserTier($userId)
    {
        $totalPoints = LoyaltyPoint::where('user_id', $userId)->sum('points');

        if ($totalPoints >= 1000)
            return 'gold';
        if ($totalPoints >= 500)
            return 'silver';
        return 'bronze';
    }

    public function getUserPoints($userId)
    {
        return LoyaltyPoint::where('user_id', $userId)->sum('points');
    }

    public function isHealthy(): bool
    {
        return true;
    }
}
