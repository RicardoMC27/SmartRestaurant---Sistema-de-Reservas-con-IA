<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['user_id', 'table_id','date','time','num_people','special_requests'];

    public function user()  { return $this->belongsTo(User::class); }
    public function order() { return $this->hasOne(Order::class); }
    public function table()
{
    return $this->belongsTo(Table::class);

}
public function rating() { return $this->hasOne(Rating::class);  }

}
