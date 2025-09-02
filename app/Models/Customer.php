<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Core\Services\EmptyRelation;

class Customer extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function loyaltyPoints()
    {
        if (!class_exists('App\Modules\Loyalty\Models\LoyaltyPoint')) {
            return new EmptyRelation($this);
        }

        return $this->hasMany('App\Modules\Loyalty\Models\LoyaltyPoint');
    }

    public function ecommerceOrders()
    {
        if (!class_exists('App\Modules\Ecommerce\Models\Order')) {
            return new EmptyRelation($this);
        }

        return $this->hasMany('App\Modules\Ecommerce\Models\Order');
    }

    public function posSales()
    {
        if (!class_exists('App\Modules\POS\Models\Sale')) {
            return new EmptyRelation($this);
        }

        return $this->hasMany('App\Modules\POS\Models\Sale');
    }
}
