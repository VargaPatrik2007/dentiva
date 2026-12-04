<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompletedAppointmentController extends Controller
{
    /**
     * Egy foglalás "teljesítettnek" jelölése.
     */
    public function store(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->doctor_id === $request->user()->id, 403);

        $appointment->update(['status' => 'completed']);

        return back()->with('status', 'A foglalást teljesítettnek jelölted.');
    }
}
