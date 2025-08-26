<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['item_name', 'item_price', 'resturant_id'];
    public function resturant()
    {
        return $this->belongsTo(Resturant::class);
    }
}
