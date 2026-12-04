<?php

use App\Models\Service;
use App\Models\User;

test('a nyilvános oldalak bárkinek elérhetők', function (string $routeName) {
    Service::factory()->create(['name' => 'Fogtömés']);

    $this->get(route($routeName))->assertOk();
})->with(['home', 'services.index', 'login', 'register']);

test('a szolgáltatások oldalon csak az aktív szolgáltatások látszanak', function () {
    Service::factory()->create(['name' => 'Fogtömés']);
    Service::factory()->inactive()->create(['name' => 'Régi kezelés']);

    $this->get(route('services.index'))
        ->assertSee('Fogtömés')
        ->assertDontSee('Régi kezelés');
});

test('belépés nélkül a védett oldalak a bejelentkezésre irányítanak', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with(['appointments.index', 'doctor.dashboard', 'admin.dashboard']);

test('a páciens nem éri el az orvosi és az admin felületet', function (string $routeName) {
    $this->actingAs(User::factory()->create())
        ->get(route($routeName))
        ->assertForbidden();
})->with(['doctor.dashboard', 'admin.dashboard']);

test('az orvos nem éri el az admin felületet', function () {
    $this->actingAs(User::factory()->doctor()->create())
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('az admin eléri az összes admin oldalt', function (string $routeName) {
    $this->seed();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route($routeName))
        ->assertOk();
})->with([
    'admin.dashboard',
    'admin.services.index',
    'admin.patients.index',
    'admin.appointments.index',
    'admin.working-hours.index',
]);

test('az orvos eléri a saját oldalait', function (string $routeName) {
    $this->actingAs(User::factory()->doctor()->create())
        ->get(route($routeName))
        ->assertOk();
})->with(['doctor.dashboard', 'doctor.appointments.index', 'doctor.working-hours.index']);
