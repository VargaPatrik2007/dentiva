<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Az összes foglalás kezelése.
 */
class AppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Appointment::with(['patient', 'doctor', 'service'])
            ->orderByDesc('starts_at')
            ->get();

        return view('admin.appointments.index', ['appointments' => $appointments]);
    }

    public function show(Appointment $appointment): View
    {
        $appointment->load(['patient', 'doctor', 'service']);

        return view('admin.appointments.show', ['appointment' => $appointment]);
    }

    public function edit(Appointment $appointment): View
    {
        return view('admin.appointments.edit', ['appointment' => $appointment]);
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        // TODO: validálás, szabad időpont ellenőrzése, mentés.

        return redirect()->route('admin.appointments.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        // TODO: törlés.

        return redirect()->route('admin.appointments.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }
}
