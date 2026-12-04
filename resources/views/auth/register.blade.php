@extends('layouts.app')

@section('title', 'Regisztráció')

@section('content')
    <div class="max-w-md mx-auto rounded border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-semibold mb-6">Regisztráció</h1>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium">Teljes név</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium">Email cím</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium">Telefonszám (nem kötelező)</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Jelszó</label>
                <input id="password" name="password" type="password" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Jelszó még egyszer</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="mt-1 w-full rounded border border-slate-300 px-3 py-2">
            </div>

            <button type="submit" class="w-full rounded bg-sky-700 px-4 py-2 text-white hover:bg-sky-800">Regisztrálok</button>
        </form>
    </div>
@endsection
