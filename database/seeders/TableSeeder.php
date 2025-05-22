<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $mesas = [
            ['name' => 'Mesa 1', 'seats' => 2, 'is_active' => true],
            ['name' => 'Mesa 2', 'seats' => 4, 'is_active' => true],
            ['name' => 'Mesa 3', 'seats' => 4, 'is_active' => true],
            ['name' => 'Mesa 4', 'seats' => 6, 'is_active' => true],
            ['name' => 'Mesa 5', 'seats' => 7, 'is_active' => true],
        ];
        Table::insert($mesas);
    }
}
