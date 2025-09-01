<?php

namespace App\Modules\POS\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\POS\Services\POSService;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    private $posService;

    public function __construct(POSService $posService)
    {
        $this->posService = $posService;
    }

    public function completeSale(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'total' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0'
        ]);

        $result = $this->posService->completeSale($validated);

        return response()->json([
            'success' => true,
            'data' => $result
        ]);
    }
}
