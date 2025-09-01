<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\Log;
use Exception;

class ModuleCommunicationHub
{
    private $dispatcher;

    public function __construct(SafeEventDispatcher $dispatcher)
    {
        $this->dispatcher = $dispatcher;
    }

    public function notify($eventClass, $data, $targetModules = [])
    {
        $event = new $eventClass($data);

        if (empty($targetModules)) {
            $this->dispatcher->dispatch($event);
        } else {
            $this->dispatcher->dispatchToModules($event, $targetModules);
        }
    }

    public function request($moduleName, $method, $params = [], $default = null)
    {
        if (!ModuleRegistry::isAvailable($moduleName)) {
            return $default;
        }

        try {
            $service = app(ModuleRegistry::getService($moduleName));
            return $service->$method(...$params);
        } catch (Exception $e) {
            Log::warning("Module request failed: {$moduleName}::{$method}");
            return $default;
        }
    }
}
