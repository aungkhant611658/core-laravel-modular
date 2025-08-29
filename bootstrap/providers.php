<?php

$providers = [
    App\Providers\AppServiceProvider::class,
];

$modulesPath = app_path('Modules');
$moduleFolders = is_dir($modulesPath) ? array_diff(scandir($modulesPath), ['.', '..']) : [];

foreach ($moduleFolders as $moduleName) {
    $providerClass = "App\\Modules\\{$moduleName}\\Providers\\{$moduleName}ServiceProvider";

    if (class_exists($providerClass)) {
        $providers[] = $providerClass;
    }
}

return $providers;

// return [
//     App\Modules\Shared\Providers\SharedServiceProvider::class,
//     App\Providers\AppServiceProvider::class,
//     App\Modules\POS\Providers\POSServiceProvider::class,
//     App\Modules\ECommerce\Providers\ECommerceServiceProvider::class,
//     App\Modules\Loyalty\Providers\LoyaltyServiceProvider::class
// ];
