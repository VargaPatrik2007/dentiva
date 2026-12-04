<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Regisztrált páciensek kezelése.
 */
class PatientController extends Controller
{
    public function index(): View
    {
        $patients = User::where('role', 'patient')
            ->withCount('appointments')
            ->orderBy('name')
            ->get();

        return view('admin.patients.index', ['patients' => $patients]);
    }

    public function show(User $patient): View
    {
        $this->ensurePatient($patient);

        $patient->load(['appointments.service', 'appointments.doctor']);

        return view('admin.patients.show', ['patient' => $patient]);
    }

    public function edit(User $patient): View
    {
        $this->ensurePatient($patient);

        return view('admin.patients.edit', ['patient' => $patient]);
    }

    public function update(Request $request, User $patient): RedirectResponse
    {
        $this->ensurePatient($patient);

        // TODO: validálás (név, email, telefon), mentés.

        return redirect()->route('admin.patients.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function destroy(User $patient): RedirectResponse
    {
        $this->ensurePatient($patient);

        // TODO: törlés (a foglalásai is törlődnek, lásd cascadeOnDelete a migrációban).

        return redirect()->route('admin.patients.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    /**
     * Ezen az oldalon csak páciensek kezelhetők, orvos vagy admin nem.
     */
    private function ensurePatient(User $user): void
    {
        abort_unless($user->isPatient(), 404);
    }
}
