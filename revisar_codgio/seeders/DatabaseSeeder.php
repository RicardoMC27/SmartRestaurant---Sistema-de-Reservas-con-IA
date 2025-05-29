<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
public function run(): void
{
    // Mesas, platos, etc.
    $this->call([
        TableSeeder::class,
        DishSeeder::class,
    ]);

    /* ─────  Usuarios de arranque ─────*/

    \App\Models\User::updateOrCreate(
        ['email' => 'user@example.com'],
        [
            'name'     => 'Usuario Demo',
            'password' => bcrypt('user123')
        ]
    );
    \App\Models\User::updateOrCreate(
        ['email' => 'ricardo@gmail.com'],
        [
            'name'     => 'Ricardo',
            'password' => bcrypt('ricardo')
        ]
    );
}

}
