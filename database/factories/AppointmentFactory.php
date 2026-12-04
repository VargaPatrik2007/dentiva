<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = now()
            ->addWeekdays(fake()->numberBetween(1, 20))
            ->setTime(fake()->numberBetween(8, 15), fake()->randomElement([0, 30]));

        return [
            'patient_id' => User::factory(),
            'doctor_id' => User::factory()->doctor(),
            'service_id' => Service::factory(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->copy()->addMinutes(30),
            'status' => 'booked',
            'notes' => fake()->optional()->sentence(),
        ];
    }

    /**
     * Lemondott foglalás.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    /**
     * Teljesített (már lezajlott) foglalás.
     */
    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $startsAt = now()->subWeekdays(fake()->numberBetween(1, 30))->setTime(10, 0);

            return [
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addMinutes(30),
                'status' => 'completed',
            ];
        });
    }
}
