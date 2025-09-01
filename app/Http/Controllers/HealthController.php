<?php

namespace App\Http\Controllers;

use App\Core\Services\ModuleHealthChecker;

class HealthController extends Controller
{
    private $healthChecker;

    public function __construct(ModuleHealthChecker $healthChecker)
    {
        $this->healthChecker = $healthChecker;
    }

    public function checkModules()
    {
        $status = $this->healthChecker->checkAllModules();

        return response()->json([
            'status' => 'success',
            'modules' => $status,
            'timestamp' => now()
        ]);
    }
}
