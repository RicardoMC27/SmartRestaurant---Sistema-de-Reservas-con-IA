<?php
namespace App\Services;

use App\Models\Dish;
use App\Models\Reservation;

class RecommendationService
{
    /** Devuelve un plato aleatorio que otros usuarios reservaron */
    public function forUser($user)
    {
        $dishIds = Reservation::where('user_id','!=',$user->id)
                     ->whereHas('order.orderItems')
                     ->with('order.orderItems')
                     ->get()
                     ->pluck('order.orderItems.*.dish_id')
                     ->flatten()
                     ->unique();

        return Dish::find($dishIds->random() ?? Dish::inRandomOrder()->first()->id);
    }
}
