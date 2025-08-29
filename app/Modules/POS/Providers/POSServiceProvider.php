<?php

namespace App\Modules\POS\Providers;

use Illuminate\Support\ServiceProvider;

class POSServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $moduleName = 'POS';
        $modulePath = app_path("Modules/$moduleName");

        $this->loadMigrationsFrom("$modulePath/Database/Migrations");

        if (file_exists("$modulePath/Routes/mobile-api.php")) {
            $this->loadRoutesFrom("$modulePath/Routes/mobile-api.php");
        }

        if (file_exists("$modulePath/Routes/web-api.php")) {
            $this->loadRoutesFrom("$modulePath/Routes/web-api.php");
        }
    }
}
