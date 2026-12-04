@extends('layouts.app')

@section('title', 'Bejelentkezés')

@section('content')
    <div class="max-w-md mx-auto rounded border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-semibold mb-6">Bejelentkezés</h1>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium">Email cím</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Jelszó</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> Emlékezz rám
            </label>

            <button type="submit" class="w-full rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Belépés</button>
        </form>

        <p class="mt-4 text-sm text-slate-600">
            Még nincs fiókod? <a href="{{ route('register') }}" class="text-sky-700 underline">Regisztrálj!</a>
        </p>
    </div>
@endsection
