<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\OrderItem;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'total',
        'status',
        'payment_status',
        'payment_method'
    ];

    /**
     * Items in the order
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * The user who created the order
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
