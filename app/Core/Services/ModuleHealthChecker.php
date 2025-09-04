<?php

namespace App\Core\Services;

use App\Enums\Module;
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
            strtolower(Module::POS->value) => ['sales', 'sale_items'],
            strtolower(Module::ECOMMERCE->value) => ['orders', 'order_items'],
            strtolower(Module::LOYALTY->value) => ['loyalty_points']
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
