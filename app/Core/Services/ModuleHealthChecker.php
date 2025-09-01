<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\Schema;

class ModuleHealthChecker
{
    public function checkAllModules()
    {
        $status = [];

        foreach (ModuleRegistry::getAvailableModules() as $module) {
            $serviceClass = ModuleRegistry::getService($module);
            $service = app($serviceClass);

            $status[$module] = [
                'available' => true,
                'healthy' => $service->isHealthy(),
                'tables_exist' => $this->checkModuleTables($module)
            ];
        }

        return $status;
    }

    private function checkModuleTables($module)
    {
        $expectedTables = [
            'pos' => ['pos_sales', 'pos_sale_items'],
            'ecommerce' => ['orders', 'order_items'],
            'loyalty' => ['loyalty_points']
        ];

        if (!isset($expectedTables[$module]))
            return true;

        foreach ($expectedTables[$module] as $table) {
            if (!Schema::hasTable($table)) {
                return false;
            }
        }

        return true;
    }
}
