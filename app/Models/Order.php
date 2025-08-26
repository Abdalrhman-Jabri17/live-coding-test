<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ["user_id", 'resturant_id', 'order_total', 'delivery_status'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function resturant()
    {
        return $this->belongsTo(Resturant::class);
    }
}
