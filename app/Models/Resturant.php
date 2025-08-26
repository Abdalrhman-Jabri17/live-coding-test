<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resturant extends Model
{
    protected $fillable = ['name', 'location'];
    public function menu()
    {
        return $this->hasOne(Menu::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
