<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request; // Pon esto arriba, si no está


class UserController extends Controller
{
    /**Panel Mi cuenta  lista de reservas del usuario*/
    public function dashboard(Request $request)
    {
        // Actualiza estados como ya tienes
    \App\Models\Reservation::updateStatusesForUser(Auth::id());

    // recoge el filtro enviado por GET, por defecto "all"
    $estado = $request->input('estado', 'all');

    // Construye la consulta
    $query = \App\Models\Reservation::with([
        'table',
        'rating',
        'order.orderItems.dish',
    ])
    ->where('user_id', Auth::id())
    ->orderByDesc('date')
    ->orderByDesc('time');

    //aplica el filtro si no es "all"
    if ($estado !== 'all') {
        $query->where('status', $estado);
    }

    $reservations = $query->paginate(5);

    return view('user.dashboard', compact('reservations', 'estado'));
    }
}
