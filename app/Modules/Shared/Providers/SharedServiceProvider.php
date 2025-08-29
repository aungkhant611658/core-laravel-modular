<?php

namespace App\Modules\Shared\Providers;

use Illuminate\Support\ServiceProvider;


class SharedServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $moduleName = 'Shared';
        $modulePath = app_path("Modules/$moduleName");

        $this->loadMigrationsFrom("$modulePath/Database/Migrations");

        if (file_exists("$modulePath/Routes/mobile-api.php")) {
            $this->loadRoutesFrom("$modulePath/Routes/mobile-api.php");
        }
    }
}
