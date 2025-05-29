<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','preferences', 'vegetarian'
    ];

    public function reservations() { return $this->hasMany(Reservation::class); }
    public function favorites()
{
    // belongsToMany porque un usuario puede tener muchos platos,
    // y un plato puede tener muchos fans (usuarios)
    return $this->belongsToMany(Dish::class, 'favorites')
                ->withTimestamps();
}

    public function ratings()      { return $this->hasMany(Rating::class); }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
