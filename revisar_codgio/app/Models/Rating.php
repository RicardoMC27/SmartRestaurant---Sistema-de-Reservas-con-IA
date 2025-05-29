<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['reservation_id','user_id','stars','comment'];

    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function user()        { return $this->belongsTo(User::class); }
}
