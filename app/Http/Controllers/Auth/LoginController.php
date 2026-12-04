<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * A bejelentkezési űrlap megjelenítése.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Bejelentkeztetés email + jelszó alapján.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Hibás email cím vagy jelszó.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route($request->user()->homeRouteName()));
    }

    /**
     * Kijelentkezés.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
