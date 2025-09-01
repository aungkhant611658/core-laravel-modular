<?php

namespace App\Modules\Loyalty\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Loyalty\Services\LoyaltyService;

class LoyaltyController extends Controller
{
    private $loyaltyService;

    public function __construct(LoyaltyService $loyaltyService)
    {
        $this->loyaltyService = $loyaltyService;
    }

    public function getCustomerPoints($customerId)
    {
        $points = $this->loyaltyService->getCustomerPoints($customerId);

        return response()->json([
            'customer_id' => $customerId,
            'total_points' => $points
        ]);
    }

    public function getCustomerTier($customerId)
    {
        $tier = $this->loyaltyService->getCustomerTier($customerId);

        return response()->json([
            'customer_id' => $customerId,
            'tier' => $tier
        ]);
    }
}
