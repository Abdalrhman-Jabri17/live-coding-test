<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ResturantController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get("/resturants", [ResturantController::class, 'index']);
Route::get("/resturants/[resturant]", [ResturantController::class, 'show']);

Route::post('/resturants/[id]/order', [OrderController::class, 'placeOrder']);
