<?php

namespace App\Modules\POS\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Modules\POS\Services\POSService;

class SalesController extends Controller
{
    private $posService;

    public function __construct(POSService $posService)
    {
        $this->posService = $posService;
    }

    public function completeSale(Request $request)
    {
        DB::beginTransaction();
        try {
            $sale = $this->posService->completeSale($request);

            DB::commit();
            return response()->json($sale, 201);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
