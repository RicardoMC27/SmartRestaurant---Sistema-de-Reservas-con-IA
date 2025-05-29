<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Panel «Mi cuenta» – lista de reservas del usuario con paginación (5-en-5).
     */
    public function dashboard()
    {
        $reservations = Reservation::with([
                'table',                     // la mesa
                'rating',                    // la valoración (si existe)
                'order.orderItems.dish',     // platos del pedido (si hay)
            ])
            ->where('user_id', Auth::id())   // solo las del usuario logeado
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->paginate(5);                  // ← aquí la paginación

        // La vista recibirá $reservations: es un LengthAwarePaginator
        return view('user.dashboard', compact('reservations'));
    }
}
