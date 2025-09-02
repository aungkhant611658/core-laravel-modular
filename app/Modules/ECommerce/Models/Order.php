<?php

namespace App\Modules\ECommerce\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\ECommerce\Models\OrderItem;

class Order extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
