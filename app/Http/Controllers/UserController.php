<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Panel “Mi cuenta” – reservas del usuario.
     */
    public function dashboard()
    {
        // Trae cada reserva con su pedido (+ platos) en orden cronológico inverso
        $reservations = Reservation::with([
            'order.orderItems.dish'   // carga platos para la vista
        ])
        ->where('user_id', Auth::id())
        ->orderByDesc('date')
        ->orderByDesc('time')
        ->get();



        return view('user.dashboard', compact('reservations'));
    }
}
