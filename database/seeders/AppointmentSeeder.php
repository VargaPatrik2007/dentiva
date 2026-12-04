<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    /**
     * Néhány minta foglalás a meglévő páciensekhez, orvosokhoz és szolgáltatásokhoz.
     */
    public function run(): void
    {
        $patients = User::where('role', 'patient')->get();
        $doctors = User::where('role', 'doctor')->get();
        $services = Service::all();

        foreach ($patients as $patient) {
            $service = $services->random();

            $appointment = Appointment::factory()->make([
                'patient_id' => $patient->id,
                'doctor_id' => $doctors->random()->id,
                'service_id' => $service->id,
            ]);

            $appointment->ends_at = $appointment->starts_at->copy()->addMinutes($service->duration_minutes);
            $appointment->save();
        }
    }
}
