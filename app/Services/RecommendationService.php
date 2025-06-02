<?php

namespace App\Services;

use App\Models\{Dish, Reservation, User};
use Illuminate\Support\Collection;

class RecommendationService
{
    public function forUser(User $user, int $tableId): ?Dish
    {
        //Cojemos los platos pedidos en esta mesa
        $dishIds = Dish::recommendedForTable($tableId)->pluck('id'); // id

        if ($dishIds->isEmpty()) {
            return null;
        }

        //filtrar si es vegetariano
        if ($user->vegetarian) {
            $dishIds = $dishIds->filter(function ($id) {
                $dish = Dish::find($id);
                return $dish && $dish->category !== 'meat';
            });
        }

        if ($dishIds->isEmpty()) {
            return null;
        }

        //ñadimos platos favoritos del usuario
        $favIds = $user->favorites()->pluck('dishes.id');
        $pool   = $dishIds->merge($favIds)->shuffle();

        $selectedId = $pool->first();

        return $selectedId ? Dish::find($selectedId) : null;
    }
}
