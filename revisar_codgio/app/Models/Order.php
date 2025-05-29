<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['reservation_id','total_price','status'];

    public function reservation() { return $this->belongsTo(Reservation::class); }
    public function orderItems()  { return $this->hasMany(OrderItem::class); }
    public function dishes()      { return $this->belongsToMany(Dish::class,'order_items')->withPivot('quantity')->withTimestamps(); }
}
