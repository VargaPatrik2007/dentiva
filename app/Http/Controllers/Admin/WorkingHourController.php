<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkingHour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Az összes orvos rendelési idejének kezelése ("szabad időpontok kezelése").
 */
class WorkingHourController extends Controller
{
    public function index(): View
    {
        $workingHours = WorkingHour::with('doctor')
            ->orderBy('doctor_id')
            ->orderBy('day_of_week')
            ->get();

        return view('admin.working-hours.index', ['workingHours' => $workingHours]);
    }

    public function create(): View
    {
        return view('admin.working-hours.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO: validálás (orvos, nap, kezdés, befejezés), mentés.

        return redirect()->route('admin.working-hours.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function edit(WorkingHour $workingHour): View
    {
        return view('admin.working-hours.edit', ['workingHour' => $workingHour]);
    }

    public function update(Request $request, WorkingHour $workingHour): RedirectResponse
    {
        // TODO: validálás, mentés.

        return redirect()->route('admin.working-hours.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function destroy(WorkingHour $workingHour): RedirectResponse
    {
        // TODO: törlés.

        return redirect()->route('admin.working-hours.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }
}
