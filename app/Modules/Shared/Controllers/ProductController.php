<?php

namespace App\Modules\Shared\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Shared\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $relationsToLoad = [];

        if ($this->is_module_enabled('POS')) {
            $relationsToLoad[] = 'posDetails';
        }

        if ($this->is_module_enabled('ECommerce')) {
            $relationsToLoad[] = 'eCommerceDetails';
        }

        $products = Product::with($relationsToLoad)->get();

        return $products;
    }

    private function is_module_enabled(string $moduleName): bool
    {
        $providerClass = "App\\Modules\\{$moduleName}\\Providers\\{$moduleName}ServiceProvider";

        $providers = require base_path('bootstrap/providers.php');

        return in_array($providerClass, $providers);
    }
}
