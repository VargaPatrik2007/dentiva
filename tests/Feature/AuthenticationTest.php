<?php

use App\Models\User;

test('a regisztráció páciens szerepkörű felhasználót hoz létre és belépteti', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Kovács Anna',
        'email' => 'anna@example.com',
        'phone' => '+36 30 123 4567',
        'password' => 'titkos-jelszo-123',
        'password_confirmation' => 'titkos-jelszo-123',
        'role' => 'admin',
    ]);

    $response->assertRedirect(route('appointments.index'));
    $this->assertAuthenticated();

    $user = User::where('email', 'anna@example.com')->first();
    expect($user->fresh()->role)->toBe('patient');
});

test('a felhasználó a szerepkörének megfelelő oldalra kerül belépés után', function (string $state, string $routeName) {
    $user = User::factory()->{$state}()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route($routeName));

    $this->assertAuthenticatedAs($user);
})->with([
    'admin' => ['admin', 'admin.dashboard'],
    'orvos' => ['doctor', 'doctor.dashboard'],
]);

test('hibás jelszóval nem lehet belépni', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'rossz-jelszo',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a felhasználó ki tud jelentkezni', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
