<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // ... dentro de DishSeeder.php -> run():
\App\Models\Dish::insert([
    [
        'name' => 'Spaghetti Carbonara',
        'description' => 'Pasta italiana clásica con salsa carbonara',
        'category' => 'Italiana',
        'price' => 9.90,
        'image' => 'plato.png'
    ],
    [
        'name' => 'Ensalada César',
        'description' => 'Clásica ensalada con pollo, croutones y aderezo César',
        'category' => 'Ensalada',
        'price' => 7.50,
        'image' => 'plato2.png'
    ],
    [
        'name' => 'Pizza Margarita',
        'description' => 'Pizza tradicional con albahaca, tomate y queso mozzarella',
        'category' => 'Italiana',
        'price' => 8.75,
        'image' => 'plato3.png'
    ],
]);

    }

}
