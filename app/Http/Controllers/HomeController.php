<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * A főoldal.
     */
    public function __invoke(): View
    {
        return view('home');
    }
}
