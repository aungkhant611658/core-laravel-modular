<?php

return [
    App\Modules\Shared\Providers\SharedServiceProvider::class,
    App\Providers\AppServiceProvider::class,
    App\Modules\POS\Providers\POSServiceProvider::class,
    App\Modules\ECommerce\Providers\ECommerceServiceProvider::class,
    App\Modules\Loyalty\Providers\LoyaltyServiceProvider::class
];
