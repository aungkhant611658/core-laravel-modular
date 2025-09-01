<?php

namespace App\Modules\Loyalty\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;

class LoyaltyPoint extends Model
{
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
