<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Services\RecommendationService;


class HomeController extends Controller
{
    public function index() {
        $recommendation = null;
        if(Auth::check()) {
            $recommendation = app(RecommendationService::class)->forUser(Auth::user());
        }
        return view('welcome',compact('recommendation'));
    }
}
