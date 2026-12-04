<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Az orvoshoz rendelt foglalások.
 */
class AppointmentController extends Controller
{
    /**
     * Az orvos összes foglalása.
     */
    public function index(Request $request): View
    {
        $appointments = $request->user()
            ->doctorAppointments()
            ->with(['patient', 'service'])
            ->orderByDesc('starts_at')
            ->get();

        return view('doctor.appointments.index', ['appointments' => $appointments]);
    }

    /**
     * Egy foglalás részletei, a páciens adataival.
     */
    public function show(Request $request, Appointment $appointment): View
    {
        abort_unless($appointment->doctor_id === $request->user()->id, 403);

        $appointment->load(['patient', 'service']);

        return view('doctor.appointments.show', ['appointment' => $appointment]);
    }
}
