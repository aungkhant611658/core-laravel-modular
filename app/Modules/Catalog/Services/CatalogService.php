<?php

namespace App\Modules\Catalog\Services;

use App\Core\Contracts\ModuleServiceInterface;
use App\Core\Events\ModuleEvent;

class CatalogService implements ModuleServiceInterface
{
    public function isHealthy(): bool
    {
        return true;
    }

    public function handleEvent(ModuleEvent $event)
    {
        // This module does not specifically handle any events yet.
        // Add event handling logic here if needed in the future.
    }

    // Add methods for product management here
}