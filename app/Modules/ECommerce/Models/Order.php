<?php

namespace App\Modules\ECommerce\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;
use App\Modules\ECommerce\Models\OrderItem;

class Order extends Model
{
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
