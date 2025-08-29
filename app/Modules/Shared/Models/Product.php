<?php

namespace App\Modules\Shared\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function isRelation($key): bool
    {
        if (method_exists($this, $key)) {
            return true;
        }

        return $this->relationResolver(get_class($this), $key) !== null;
    }

    // public function posDetails()
    // {
    //     return $this->hasOne(\App\Modules\POS\Models\PosProductDetail::class);
    // }

    // public function eCommerceDetails()
    // {
    //     return $this->hasOne(\App\Modules\ECommerce\Models\EcommerceProductDetail::class);
    // }
}
