<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reservation extends Model
{
    protected $fillable = ['user_id', 'table_id','date','time','num_people','special_requests'];
// Este método actualiza el estado de todas las reservas de un usuario
public static function updateStatusesForUser($userId)
{
    //busca todas las reservas de ese usuario
    $reservations = self::where('user_id', $userId)->get();

    //por cada reserva...
    foreach ($reservations as $reservation) {
        // uno la fecha y hora en un solo objeto de fecha
        $reservationDateTime = \Carbon\Carbon::parse($reservation->date . ' ' . $reservation->time);

        //si la reserva no está cancelada y ya ha pasado la fecha/hora, la ponemos en "finalizada"
        if ($reservation->status !== 'cancelled' && $reservationDateTime->isPast()) {
            if ($reservation->status !== 'finalized') {
                $reservation->status = 'finalized';
                $reservation->save();
            }
        }
        //sie esta pendientey todavía es futura, la poncgo como active
        elseif ($reservation->status === 'pending' && $reservationDateTime->isFuture()) {
            $reservation->status = 'active';
            $reservation->save();
        }
    }
}

    public function user()  { return $this->belongsTo(User::class); }
    public function order() { return $this->hasOne(Order::class); }
    public function table()
{
    return $this->belongsTo(Table::class);

}
public function rating() { return $this->hasOne(Rating::class);  }

}


