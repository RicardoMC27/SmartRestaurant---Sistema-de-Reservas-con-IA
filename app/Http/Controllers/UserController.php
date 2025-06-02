<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**Panel Mi cuenta  lista de reservas del usuario*/
    public function dashboard()
    {
        $reservations = Reservation::with([
            'table',                     //mesa
            'rating',                    // valoración (si existe)
            'order.orderItems.dish',     // platos del pedid
        ])
            ->where('user_id', Auth::id())   //solo los que hayan iniciado sesion
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->paginate(5);                  //paginacion

        // La vista recibirá $reservations: es un LengthAwarePaginator
        return view('user.dashboard', compact('reservations'));
    }
}
