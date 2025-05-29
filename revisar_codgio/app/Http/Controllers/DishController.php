<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
        public function show(Dish $dish)
    {
        return view('dishes.show', compact('dish'));
    }
}
