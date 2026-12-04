<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * A sorrend fontos: előbb kellenek a felhasználók és a szolgáltatások,
     * mert a rendelési idők és a foglalások ezekre hivatkoznak.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            WorkingHourSeeder::class,
            AppointmentSeeder::class,
        ]);
    }
}
