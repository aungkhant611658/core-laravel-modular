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
        $query = Product::query();

        $productInstance = new Product();

        if ($productInstance->isRelation('posDetails')) {
            $query->with('posDetails');
        }

        if ($productInstance->isRelation('eCommerceDetails')) {
            $query->with('eCommerceDetails');
        }

        $products = $query->get();

        return $products;
    }
}
