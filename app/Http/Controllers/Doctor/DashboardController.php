<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Az orvos kezdőoldala: a mai foglalásai.
     */
    public function __invoke(Request $request): View
    {
        $todaysAppointments = $request->user()
            ->doctorAppointments()
            ->with(['patient', 'service'])
            ->whereDate('starts_at', today())
            ->where('status', 'booked')
            ->orderBy('starts_at')
            ->get();

        return view('doctor.dashboard', ['todaysAppointments' => $todaysAppointments]);
    }
}
