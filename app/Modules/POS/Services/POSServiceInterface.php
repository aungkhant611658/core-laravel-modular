<?php

namespace App\Modules\POS\Services;

use App\Core\Contracts\ModuleServiceInterface;
use Illuminate\Http\Request;

interface POSServiceInterface extends ModuleServiceInterface
{
    public function completeSale(Request $request);
}
