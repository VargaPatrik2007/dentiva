<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * A páciens saját foglalásai: lista, új foglalás, módosítás, lemondás.
 */
class AppointmentController extends Controller
{
    /**
     * A bejelentkezett páciens foglalásai.
     */
    public function index(Request $request): View
    {
        $appointments = $request->user()
            ->appointments()
            ->with(['service', 'doctor'])
            ->orderByDesc('starts_at')
            ->get();

        return view('appointments.index', ['appointments' => $appointments]);
    }

    /**
     * Új időpont foglalása: szolgáltatás, orvos és időpont kiválasztása.
     */
    public function create(): View
    {
        return view('appointments.create', [
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
            'doctors' => User::where('role', 'doctor')->orderBy('name')->get(),
        ]);
    }

    /**
     * Az új foglalás mentése.
     */
    public function store(Request $request): RedirectResponse
    {
        // TODO: validálás, szabad időpont ellenőrzése a working_hours és a meglévő foglalások alapján, mentés.

        return redirect()->route('appointments.index')->with('status', 'Az időpontfoglalás még fejlesztés alatt áll.');
    }

    /**
     * Egy saját foglalás módosítása (űrlap).
     */
    public function edit(Request $request, Appointment $appointment): View
    {
        $this->ensureOwnAppointment($request, $appointment);

        return view('appointments.edit', ['appointment' => $appointment]);
    }

    /**
     * A módosított foglalás mentése.
     */
    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->ensureOwnAppointment($request, $appointment);

        // TODO: validálás, szabad időpont ellenőrzése, mentés.

        return redirect()->route('appointments.index')->with('status', 'A foglalás módosítása még fejlesztés alatt áll.');
    }

    /**
     * Foglalás lemondása. Nem töröljük, csak "cancelled" állapotba tesszük,
     * így a rendelő később is látja.
     */
    public function destroy(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->ensureOwnAppointment($request, $appointment);

        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('appointments.index')->with('status', 'A foglalást lemondtad.');
    }

    /**
     * Más páciens foglalásához nem lehet hozzányúlni.
     */
    private function ensureOwnAppointment(Request $request, Appointment $appointment): void
    {
        abort_unless($appointment->patient_id === $request->user()->id, 403);
    }
}
