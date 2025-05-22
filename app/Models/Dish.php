<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    protected $fillable = ['name','description','category','price','image'];

    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function ratings()    { return $this->hasMany(Rating::class); }
}
