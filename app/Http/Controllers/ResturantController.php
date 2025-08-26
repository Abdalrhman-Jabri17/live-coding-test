<?php

namespace App\Http\Controllers;

use App\Models\Resturant;
use Illuminate\Http\Request;

class ResturantController extends Controller
{
    public function index()
    {
        return response()->json(Resturant::all());
    }
    public function show(Resturant $resturant)
    {
        return response()->json(Resturant::with('menu')->get());
    }
}
