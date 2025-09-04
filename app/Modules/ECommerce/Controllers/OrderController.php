<?php

namespace App\Modules\ECommerce\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Modules\ECommerce\Services\ECommerceService;

class OrderController extends Controller
{
    protected $ecommerceService;

    public function __construct(ECommerceService $ecommerceService)
    {
        $this->ecommerceService = $ecommerceService;
    }

    public function index()
    {
        $user = Auth::user();
        $orders = $this->ecommerceService->getUserOrders($user);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $order = $this->ecommerceService->createOrderFromRequest($request);

            DB::commit();
            return response()->json($order, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
