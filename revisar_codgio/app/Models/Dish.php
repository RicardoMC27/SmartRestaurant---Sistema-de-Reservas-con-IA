<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Dish extends Model
{
    use HasFactory;

    /** @var string[] */
    protected $fillable = ['name', 'description', 'category', 'price', 'image'];

    /* ───────────── Relaciones ───────────── */

    /** Relación con OrderItem */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Relación con Rating */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /** Relación con usuarios que lo han marcado como favorito */
    public function fans()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    /* ───────────── Recomendación ───────────── */

    /**
     * Devuelve hasta 4 platos más pedidos en una mesa concreta.
     *
     * @param int $tableId
     * @return Collection<Dish>
     */
    public static function recommendedForTable(int $tableId): Collection
    {
        return self::select('dishes.*')
            ->join('order_items', 'order_items.dish_id', '=', 'dishes.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('reservations', 'reservations.id', '=', 'orders.reservation_id')
            ->where('reservations.table_id', $tableId)
            ->groupBy([
                'dishes.id',
                'dishes.name',
                'dishes.description',
                'dishes.category',
                'dishes.price',
                'dishes.image',
                'dishes.created_at',
                'dishes.updated_at',
            ])
            ->orderByRaw('SUM(order_items.quantity) DESC')
            ->limit(4)
            ->get();
    }
}
