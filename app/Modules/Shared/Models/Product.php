<?php

namespace App\Modules\Shared\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    // public function posDetails()
    // {
    //     return $this->hasOne(\App\Modules\POS\Models\PosProductDetail::class);
    // }

    // public function eCommerceDetails()
    // {
    //     return $this->hasOne(\App\Modules\ECommerce\Models\EcommerceProductDetail::class);
    // }
}
