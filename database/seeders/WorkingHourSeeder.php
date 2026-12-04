<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Database\Seeder;

class WorkingHourSeeder extends Seeder
{
    /**
     * Minden orvos hétfőtől péntekig 8 és 16 óra között rendel.
     */
    public function run(): void
    {
        $doctors = User::where('role', 'doctor')->get();

        foreach ($doctors as $doctor) {
            foreach (range(1, 5) as $dayOfWeek) {
                WorkingHour::factory()->create([
                    'doctor_id' => $doctor->id,
                    'day_of_week' => $dayOfWeek,
                    'start_time' => '08:00',
                    'end_time' => '16:00',
                ]);
            }
        }
    }
}
