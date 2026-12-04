<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * A rendelő aktív szolgáltatásainak listája (nyilvános oldal).
     */
    public function index(): View
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('services.index', ['services' => $services]);
    }
}
