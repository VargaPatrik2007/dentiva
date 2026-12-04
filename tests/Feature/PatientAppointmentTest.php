<?php

use App\Models\Appointment;
use App\Models\User;

test('a páciens csak a saját foglalásait látja', function () {
    $patient = User::factory()->create();
    $ownAppointment = Appointment::factory()->for($patient, 'patient')->create();
    $otherAppointment = Appointment::factory()->create();

    $this->actingAs($patient)
        ->get(route('appointments.index'))
        ->assertOk()
        ->assertSee($ownAppointment->service->name)
        ->assertDontSee($otherAppointment->service->name);
});

test('a páciens le tudja mondani a saját foglalását', function () {
    $patient = User::factory()->create();
    $appointment = Appointment::factory()->for($patient, 'patient')->create();

    $this->actingAs($patient)
        ->delete(route('appointments.destroy', $appointment))
        ->assertRedirect(route('appointments.index'));

    expect($appointment->fresh()->status)->toBe('cancelled');
});

test('a páciens nem mondhatja le más foglalását', function () {
    $appointment = Appointment::factory()->create();

    $this->actingAs(User::factory()->create())
        ->delete(route('appointments.destroy', $appointment))
        ->assertForbidden();

    expect($appointment->fresh()->status)->toBe('booked');
});

test('az orvos teljesítettnek jelölheti a hozzá rendelt foglalást', function () {
    $appointment = Appointment::factory()->create();

    $this->actingAs($appointment->doctor)
        ->post(route('doctor.completed-appointments.store', $appointment))
        ->assertRedirect();

    expect($appointment->fresh()->status)->toBe('completed');
});

test('az orvos nem jelölheti teljesítettnek más orvos foglalását', function () {
    $appointment = Appointment::factory()->create();

    $this->actingAs(User::factory()->doctor()->create())
        ->post(route('doctor.completed-appointments.store', $appointment))
        ->assertForbidden();
});
