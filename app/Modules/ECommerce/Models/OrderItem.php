<?php

namespace App\Modules\ECommerce\Models;

use App\Modules\ECommerce\Models\Order;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
