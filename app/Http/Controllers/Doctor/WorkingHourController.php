<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\WorkingHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Az orvos saját rendelési ideje (időbeosztás).
 */
class WorkingHourController extends Controller
{
    public function index(Request $request): View
    {
        $workingHours = $request->user()->workingHours()->orderBy('day_of_week')->get();

        return view('doctor.working-hours.index', ['workingHours' => $workingHours]);
    }

    public function create(): View
    {
        return view('doctor.working-hours.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO: validálás, mentés a bejelentkezett orvoshoz.

        return redirect()->route('doctor.working-hours.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function edit(Request $request, WorkingHour $workingHour): View
    {
        abort_unless($workingHour->doctor_id === $request->user()->id, 403);

        return view('doctor.working-hours.edit', ['workingHour' => $workingHour]);
    }

    public function update(Request $request, WorkingHour $workingHour): RedirectResponse
    {
        abort_unless($workingHour->doctor_id === $request->user()->id, 403);

        // TODO: validálás, mentés.

        return redirect()->route('doctor.working-hours.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function destroy(Request $request, WorkingHour $workingHour): RedirectResponse
    {
        abort_unless($workingHour->doctor_id === $request->user()->id, 403);

        // TODO: törlés.

        return redirect()->route('doctor.working-hours.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }
}
