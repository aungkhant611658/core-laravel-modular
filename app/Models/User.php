<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Core\Services\EmptyRelation;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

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
