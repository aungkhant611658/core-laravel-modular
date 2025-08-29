<?php

namespace App\Modules\POS\Providers;

use App\Modules\POS\Models\PosProductDetail;
use App\Modules\Shared\Models\Product;
use Illuminate\Support\ServiceProvider;
use App\Modules\POS\Models\Concerns\HasProductDetails;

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

        Product::resolveRelationUsing('posDetails', function ($productModel) {
            /** @var \App\Modules\Shared\Models\Product $productModel */
            return $productModel->hasOne(PosProductDetail::class);
        });
    }
}
