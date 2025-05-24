<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dish;


use App\Services\RecommendationService;


class HomeController extends Controller
{
    public function index() {
        $recommendation = null;
        if(Auth::check()) {
            //$recommendation = app(RecommendationService::class)->forUser(Auth::user());
            $recommendation = Dish::inRandomOrder()->first();

        }
        return view('welcome',compact('recommendation'));
    }
}
