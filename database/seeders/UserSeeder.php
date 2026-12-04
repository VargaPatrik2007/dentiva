<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Létrehozza a teszt felhasználókat. Mindegyik jelszava: "password".
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin Anna',
            'email' => 'admin@dentiva.test',
        ]);

        User::factory()->doctor()->create([
            'name' => 'Dr. Fog Ferenc',
            'email' => 'orvos@dentiva.test',
        ]);

        User::factory()->create([
            'name' => 'Teszt Páciens',
            'email' => 'paciens@dentiva.test',
        ]);

        User::factory(10)->create();
    }
}
