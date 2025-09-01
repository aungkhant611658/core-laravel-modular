<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Core\Services\ModuleRegistry;
use App\Core\Services\ModuleCommunicationHub;
use App\Core\Services\SafeEventDispatcher;
use App\Core\Services\NullModuleService;

class ModularAppServiceProvider extends ServiceProvider
{
    public function register()
    {
        // Register core services
        $this->app->singleton(ModuleCommunicationHub::class);
        $this->app->singleton(SafeEventDispatcher::class);

        // Auto-register available modules
        $this->registerAvailableModules();
    }

    public function boot()
    {
        // Register event listeners for available modules
        $this->registerEventListeners();
    }

    private function registerAvailableModules()
    {
        $modules = [
            'pos' => 'App\Modules\POS\Services\POSService',
            'ecommerce' => 'App\Modules\ECommerce\Services\EcommerceService',
            'loyalty' => 'App\Modules\Loyalty\Services\LoyaltyService',
        ];

        foreach ($modules as $name => $serviceClass) {
            if (class_exists($serviceClass)) {
                ModuleRegistry::register($name, $serviceClass);
                $this->app->singleton($serviceClass);

                // Create interface binding
                $interface = str_replace('Service', 'ServiceInterface', $serviceClass);
                if (interface_exists($interface)) {
                    $this->app->bind($interface, $serviceClass);
                }
            }
        }

        // Bind null services for missing modules
        $this->bindNullServices($modules);
    }

    private function bindNullServices($modules)
    {
        foreach ($modules as $name => $serviceClass) {
            $interface = str_replace('Service', 'ServiceInterface', $serviceClass);

            if (interface_exists($interface) && !$this->app->bound($interface)) {
                $this->app->bind($interface, NullModuleService::class);
            }
        }
    }

    private function registerEventListeners()
    {
        $events = [
            'App\Core\Events\SaleCompleted',
            'App\Core\Events\OrderCreated',
            'App\Core\Events\CustomerRegistered',
            'App\Core\Events\InventoryUpdated'
        ];

        foreach ($events as $eventClass) {
            if (class_exists($eventClass)) {
                $this->app['events']->listen($eventClass, function ($event) {
                    foreach (ModuleRegistry::getAvailableModules() as $moduleName) {
                        if (ModuleRegistry::isAvailable($moduleName)) {
                            $service = app(ModuleRegistry::getService($moduleName));
                            $service->handleEvent($event);
                        }
                    }
                });
            }
        }
    }
}
