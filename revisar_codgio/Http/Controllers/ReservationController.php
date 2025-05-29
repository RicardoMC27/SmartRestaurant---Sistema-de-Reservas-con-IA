<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Reservation;
use App\Models\Table;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\ReservationCreated;
use App\Notifications\ReservaConfirmadaNotification;
use App\Services\RecommendationService;



class ReservationController extends Controller
{
    /* ---------- FORM NUEVA RESERVA ---------- */
public function create(Request $request)
{
    $tables  = Table::where('is_active', true)->orderBy('id')->get();
    $dishes  = Dish::with('fans')->get();

    $preDate = $request->input('date');
    $preTime = $request->input('time');

    $recommendations = [];
    foreach ($tables as $t) {
        $topDishes = \App\Models\Dish::recommendedForTable($t->id);
        $recommendations[$t->id] = $topDishes->isNotEmpty()
            ? $topDishes->pluck('name')->take(2)->implode(', ')
            : '';
    }

    return view('reservations.create', compact('tables', 'dishes', 'preDate', 'preTime', 'recommendations'));
}


    /* ---------- AJAX mesas ocupadas ---------- */
    public function busy(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
        ]);

        return response()->json(
            Reservation::where('date', $request->date)
                ->where('time', $request->time)
                ->pluck('table_id')
        );
    }

    /* ---------- GUARDAR RESERVA ---------- */
    public function store(Request $request)
    {
        $data = $request->validate([
            'table_id'   => ['required', 'exists:tables,id'],
            'date'       => ['required', 'date', 'after_or_equal:today'],
            'time'       => ['required'],
            'num_people' => ['required', 'integer', 'min:1'],
            'dishes'     => ['array'],
            'dishes.*'   => ['exists:dishes,id'],
        ]);

        // ¿mesa libre?
        abort_if(
            Reservation::where('table_id', $data['table_id'])
                ->where('date', $data['date'])
                ->where('time', $data['time'])
                ->exists(),
            422,
            'Esa mesa ya está reservada'
        );

        $reservation = Reservation::create([
            'user_id'    => Auth::id(),
            'table_id'   => $data['table_id'],
            'date'       => $data['date'],
            'time'       => $data['time'],
            'num_people' => $data['num_people'],
        ]);

        /* — Pedido anticipado opcional — */
        if ($request->filled('dishes')) {
            $order = $reservation->order()->create(['status' => 'pending']);
            $total = 0;
            foreach ($request->dishes as $dishId) {
                $qty  = $request->input("qty_$dishId", 1);
                $dish = Dish::find($dishId);
                $order->orderItems()->create([
                    'dish_id' => $dishId,
                    'quantity' => $qty
                ]);
                $total += $dish->price * $qty;
            }
            $order->update(['total_price' => $total]);
        }

        /* — Notificación en tiempo real — */
        event(new \App\Events\ReservationCreated($reservation));
        Auth::user()->notify(new ReservaConfirmadaNotification($reservation));  // ⬅️ NUEVA


        return redirect()
            ->route('user.dashboard')
            ->with('status', '¡Reserva registrada con éxito!');
    }


    /* ---------- VALORAR RESERVA ---------- */
    public function rate(Request $request, Reservation $reservation)
    {
        abort_if($reservation->user_id !== Auth::id(), 403);

        $data = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:255',
        ]);

        Rating::updateOrCreate(
            ['reservation_id' => $reservation->id, 'user_id' => Auth::id()],
            ['stars' => $data['rating'], 'comment' => $data['comment']]
        );

        return back()->with('status', '¡Gracias! Valoración guardada.');
    }

    public function destroy(Reservation $reservation) {
    // PARA VERIFICAR Auth::id() == $reservation->user_id ASI AUTORIZAMOS
    $reservation->delete();
    return redirect()->route('user.dashboard')
                     ->with('status', 'Reserva cancelada exitosamente.');
}

}
