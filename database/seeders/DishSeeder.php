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
        \App\Models\Dish::insert([
            ['name' => 'Spaghetti Carbonara', 'description' => 'Pasta italiana', 'category' => 'Italiana', 'price' => 9.90],
            ['name' => 'Ensalada César',       'description' => 'Clásica ensalada', 'category' => 'Ensalada', 'price' => 7.50],
            // AÑADIRE MAS PLATOS
        ]);
    }

}
