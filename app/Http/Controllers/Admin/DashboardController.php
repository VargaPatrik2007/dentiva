<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Az admin kezdőoldala néhány összesítő számmal.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'patientCount' => User::where('role', 'patient')->count(),
            'serviceCount' => Service::count(),
            'upcomingAppointmentCount' => Appointment::where('status', 'booked')
                ->where('starts_at', '>=', now())
                ->count(),
        ]);
    }
}
