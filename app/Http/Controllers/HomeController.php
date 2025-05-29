<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dish;


use App\Services\RecommendationService;


class HomeController extends Controller
{
    public function index()
    {
        $recommendation = null;

        if (Auth::check()) {
            $lastRes = \App\Models\Reservation::where('user_id', Auth::id())
                ->orderByDesc('date')->orderByDesc('time')->first();

            // Llamar si la última reserva existe Y tiene table_id válido
            if ($lastRes && $lastRes->table_id) {
                $recommendation = app(\App\Services\RecommendationService::class)
                    ->forUser(Auth::user(), $lastRes->table_id);
            }
            // Si no hay reserva o no hay mesa, cojo un plato aleatorio
            if (! $recommendation) {
                $recommendation = \App\Models\Dish::inRandomOrder()->first();
            }
        }

        // platos destacados
        $featuredDishes = \App\Models\Dish::inRandomOrder()->take(3)->get();

        // las pasamos a la vista
        return view('welcome', [
            'recommendation' => $recommendation,
            'featuredDishes' => $featuredDishes
        ]);
    }
}
