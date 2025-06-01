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
            return null;  //no hay no recomenda nada
        }

        //filtrar si es vegetariano
        if ($user->vegetarian) {
            $dishIds = $dishIds->filter(function ($id) {
                $dish = Dish::find($id);
                return $dish && $dish->category !== 'meat';
            });
        }

        if ($dishIds->isEmpty()) {
            return null;  // Tras el filtro, no queda nada
        }

        //ñadimos platos favoritos del usuario (más probabilidades)
        $favIds = $user->favorites()->pluck('dishes.id');  // lista de IDs marcados con corazon
        $pool   = $dishIds->merge($favIds)->shuffle();     // duplicamos favoritos y barajamos

        // Paso 4: Seleccionar el primero
        $selectedId = $pool->first();

        return $selectedId ? Dish::find($selectedId) : null;
    }
}
