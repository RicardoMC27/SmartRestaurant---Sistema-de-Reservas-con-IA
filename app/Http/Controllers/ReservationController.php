<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Formulario «Nueva reserva».
     * Muestra el plano de mesas y (opcionalmente) los platos.
     */
    public function create(Request $request)
    {
        // 1 · Listado completo de mesas activas
        $tables = Table::where('is_active', true)->orderBy('id')->get();

        // ───── 1 · Mesas del plano ─────
        // ⇒ Si mi tabla “tables” TIENE la columna is_active:
        // $tables = Table::where('is_active', true)->orderBy('id')->get();
        // ⇒ Si NO la tengo todavía :

        $dishes = Dish::all();
        // return view('reservations.create', compact('tables', 'platos'));

        // 3 · Envía a la vista la fecha+hora (si ya las eligieron en un paso previo)
        $preDate = $request->input('date');
        $preTime = $request->input('time');

        return view('reservations.create', compact('tables', 'dishes', 'preDate', 'preTime'));
    }

    public function busy(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
        ]);

        $busyIds = Reservation::where('date', $request->date)
            ->where('time', $request->time)
            ->pluck('table_id');

        return response()->json($busyIds);
    }

    /**
     * Guarda la reserva y, si el usuario marcó platos,
     * crea el pedido anticipado.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'table_id'   => ['required', 'exists:tables,id'],
            'date'       => ['required', 'date', 'after_or_equal:today'],
            'time'       => ['required'],
            'num_people' => ['required', 'integer', 'min:1'],
            'platos'     => ['array'],
            'platos.*'   => ['exists:dishes,id'],
        ]);



        // Comprueba que la mesa esté libre a esa hora
        $busy = Reservation::where('table_id', $data['table_id'])
            ->where('date', $data['date'])
            ->where('time', $data['time'])
            ->exists();

        if ($busy) {
            return back()->withErrors(['mesa' => 'Esa mesa ya está reservada.'])->withInput();
        }

        // ——— 1 · Crear la reserva ———
        $reserva = Reservation::create([
            'user_id'    => Auth::id(),
            'table_id'   => $data['table_id'],
            'date'       => $data['date'],
            'time'       => $data['time'],
            'num_people' => $data['num_people'],
        ]);

        // ───── 2 · Crear pedido anticipado (opcional) ─────
        if ($request->filled('platos')) {
            $order = $reserva->order()->create(['status' => 'pending']);
            $total = 0;

            foreach ($request->platos as $platoId) {
                $qty   = $request->input("cantidad_$platoId", 1);
                $plato = Dish::find($platoId);

                $order->orderItems()->create([
                    'dish_id'  => $platoId,
                    'quantity' => $qty,
                ]);

                $total += $plato->price * $qty;
            }
            $order->update(['total_price' => $total]);
        }

        return redirect()
            ->route('user.dashboard')
            ->with('status', '¡Reserva registrada con éxito!');
    }
}
