<?php

namespace App\Modules\ECommerce\Services;

use App\Core\Contracts\ModuleServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\User;

interface ECommerceServiceInterface extends ModuleServiceInterface
{
    public function getUserOrders(User $user);

    public function createOrderFromRequest(Request $request);
}
