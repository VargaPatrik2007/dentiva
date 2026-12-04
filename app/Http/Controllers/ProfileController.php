<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * A bejelentkezett páciens saját adatai.
     */
    public function show(Request $request): View
    {
        return view('profile.show', ['user' => $request->user()]);
    }
}
