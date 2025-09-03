<?php

namespace App\Core\Services;

class ModuleRegistry
{
    private static $availableModules = [];

    public static function register($moduleName, $serviceClass)
    {
        if (class_exists($serviceClass)) {
            self::$availableModules[strtolower($moduleName)] = $serviceClass;
        }
    }

    public static function isAvailable($moduleName): bool
    {
        return isset(self::$availableModules[strtolower($moduleName)]);
    }

    public static function getService($moduleName)
    {
        return self::$availableModules[strtolower($moduleName)] ?? null;
    }

    public static function getAvailableModules(): array
    {
        return array_keys(self::$availableModules);
    }
}
