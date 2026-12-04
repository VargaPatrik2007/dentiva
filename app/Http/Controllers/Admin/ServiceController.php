<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Szolgáltatások kezelése (felvétel, módosítás, törlés).
 */
class ServiceController extends Controller
{
    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // TODO: validálás (név, leírás, időtartam, ár), mentés.

        return redirect()->route('admin.services.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', ['service' => $service]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        // TODO: validálás, mentés.

        return redirect()->route('admin.services.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        // TODO: ha van foglalása, ne töröljük, hanem tegyük inaktívvá (is_active = false).

        return redirect()->route('admin.services.index')->with('status', 'Ez a funkció még fejlesztés alatt áll.');
    }
}
