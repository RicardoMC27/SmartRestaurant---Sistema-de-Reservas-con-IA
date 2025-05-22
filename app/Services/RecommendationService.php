<?php

namespace App\Services;

use App\Models\Dish;
use App\Models\User;
class RecommendationService
{
    public function forUser(User $user)
    {
        // 1 Perfil rápido: categoría más pedida
        $cats = $user->reservations->flatMap(fn($r)=>$r->order?->orderItems?->map(fn($i)=>$i->dish->category)??[]);
        if($cats->isEmpty()) return null;
        $topCat = $cats->countBy()->sortDesc()->keys()->first();

        // 2 Plato no consumido de esa categoría
        $tried = $cats = $user->reservations->flatMap(fn($r)=>$r->order?->orderItems?->pluck('dish_id')??[]);
        return Dish::where('category',$topCat)->whereNotIn('id',$tried)->inRandomOrder()->first();
    }
}
