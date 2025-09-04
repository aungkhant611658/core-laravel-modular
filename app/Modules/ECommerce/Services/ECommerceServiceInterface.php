<?php

namespace App\Modules\ECommerce\Services;

use App\Models\User;
use Illuminate\Http\Request;
use App\Core\Contracts\ModuleServiceInterface;

interface ECommerceServiceInterface extends ModuleServiceInterface
{
    public function getUserOrders(User $user);

    public function createOrderFromRequest(Request $request);
}
