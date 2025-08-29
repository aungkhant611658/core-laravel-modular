<?php

namespace App\Modules\ECommerce\Providers;

use App\Modules\ECommerce\Models\EcommerceProductDetail;
use App\Modules\Shared\Models\Product;
use Illuminate\Support\ServiceProvider;

class ECommerceServiceProvider extends ServiceProvider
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
        $moduleName = 'ECommerce';
        $modulePath = app_path("Modules/$moduleName");

        $this->loadMigrationsFrom("$modulePath/Database/Migrations");

        if (file_exists("$modulePath/Routes/mobile-api.php")) {
            $this->loadRoutesFrom("$modulePath/Routes/mobile-api.php");
        }

        Product::resolveRelationUsing('eCommerceDetails', function ($productModel) {
            /** @var \App\Modules\Shared\Models\Product $productModel */
            return $productModel->hasOne(EcommerceProductDetail::class);
        });
    }
}
