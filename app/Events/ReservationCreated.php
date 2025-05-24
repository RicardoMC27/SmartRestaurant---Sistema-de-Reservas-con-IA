<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class ReservationCreated implements ShouldBroadcast
{
    use SerializesModels;

public $reservation;
public function __construct($reservation){ $this->reservation=$reservation; }
public function broadcastOn(){ return new Channel('reservations'); }
public function broadcastWith(){ return [
     'id'=>$this->reservation->id,
     'mesa'=>$this->reservation->table->name,
     'fecha'=>$this->reservation->date,
     'hora'=>$this->reservation->time,
     'personas'=>$this->reservation->num_people
]; }
}
