<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        $request->validate([
            'user_id' => ['exists:users,id'],
            'resturant_id' => ['exists:resturants,id']
        ]);

    }
}
