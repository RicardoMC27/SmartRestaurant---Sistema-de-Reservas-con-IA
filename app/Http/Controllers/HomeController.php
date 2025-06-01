<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dish;
use App\Services\AiMenuService;
use Illuminate\Support\Facades\Cache;


use App\Services\RecommendationService;


class HomeController extends Controller
{
    public function index()
    {
        $recommendation = null;
        $aiInfo = [];

        if (Auth::check()) {
            $lastRes = \App\Models\Reservation::where('user_id', Auth::id())
                ->orderByDesc('date')->orderByDesc('time')->first();

            // Llamamos si la última reserva existey es valido
            if ($lastRes && $lastRes->table_id) {
                $recommendation = app(\App\Services\RecommendationService::class)
                    ->forUser(Auth::user(), $lastRes->table_id);
            }
            // Si no hay reserva o no hay mesa, cojo un plato aleatorio
            if (! $recommendation) {
                $recommendation = \App\Models\Dish::inRandomOrder()->first();
            }
            $candidatos = \App\Models\Dish::inRandomOrder()->take(10)->get();
            $aiInfo = app(AiMenuService::class)->suggestionsFor(Auth::user(), $candidatos);
        }

        // platos destacados
        $featuredDishes = \App\Models\Dish::inRandomOrder()->take(3)->get();

        // las pasamos a la vista
        return view('welcome', [
            'recommendation' => $recommendation,
            'featuredDishes' => $featuredDishes,
            'aiInfo'         => $aiInfo
        ]);
    }
}
