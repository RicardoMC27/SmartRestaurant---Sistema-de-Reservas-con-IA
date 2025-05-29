<?php

namespace App\Services;

use App\Models\{Dish, Reservation, User};
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Devuelve un plato recomendado teniendo en cuenta:
     *  - Pedidos en la mesa seleccionada
     *  - Preferencias vegetarianas
     *  - Favoritos del usuario (más probabilidad)
     */
    public function forUser(User $user, int $tableId): ?Dish
    {
        // Paso 1: Obtener platos pedidos en esta mesa
        $dishIds = Dish::recommendedForTable($tableId)->pluck('id'); // Collection de IDs

        if ($dishIds->isEmpty()) {
            return null;  // No hay datos, no recomendamos nada
        }

        // Paso 2: Filtrar si es vegetariano
        if ($user->vegetarian) {
            $dishIds = $dishIds->filter(function ($id) {
                $dish = Dish::find($id);
                return $dish && $dish->category !== 'meat';
            });
        }

        if ($dishIds->isEmpty()) {
            return null;  // Tras el filtro, no queda nada
        }

        // Paso 3: Añadir platos favoritos del usuario (más probabilidades)
        $favIds = $user->favorites()->pluck('dishes.id');  // lista de IDs marcados con ♥
        $pool   = $dishIds->merge($favIds)->shuffle();     // duplicamos favoritos y barajamos

        // Paso 4: Seleccionar el primero
        $selectedId = $pool->first();

        return $selectedId ? Dish::find($selectedId) : null;
    }
}
