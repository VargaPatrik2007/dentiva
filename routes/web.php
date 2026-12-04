<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Doctor;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nyilvános oldalak (bárki láthatja)
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

/*
|--------------------------------------------------------------------------
| Bejelentkezés és regisztráció (csak ha még NEM vagy belépve)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Páciens felület (belépve, "patient" szerepkörrel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Saját foglalások: lista, új foglalás, módosítás, lemondás
    Route::resource('appointments', AppointmentController::class)->except('show');
});

/*
|--------------------------------------------------------------------------
| Orvos felület (belépve, "doctor" szerepkörrel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {
        Route::get('/', Doctor\DashboardController::class)->name('dashboard');

        Route::resource('appointments', Doctor\AppointmentController::class)->only(['index', 'show']);
        Route::post('/completed-appointments/{appointment}', [Doctor\CompletedAppointmentController::class, 'store'])
            ->name('completed-appointments.store');

        Route::resource('working-hours', Doctor\WorkingHourController::class)->except('show');
    });

/*
|--------------------------------------------------------------------------
| Admin felület (belépve, "admin" szerepkörrel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('services', Admin\ServiceController::class)->except('show');
        Route::resource('patients', Admin\PatientController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
        Route::resource('appointments', Admin\AppointmentController::class)->except(['create', 'store']);
        Route::resource('working-hours', Admin\WorkingHourController::class)->except('show');
    });
