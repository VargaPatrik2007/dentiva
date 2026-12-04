<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Főoldal') – Dentiva</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800">
    {{-- Fejléc és menü: minden oldalon ugyanaz --}}
    <header class="bg-white border-b border-slate-200">
        <nav class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-6 gap-y-2">
            <a href="{{ route('home') }}" class="text-xl font-semibold text-sky-700">🦷 Dentiva</a>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
                <a href="{{ route('home') }}" class="hover:text-sky-700">Főoldal</a>
                <a href="{{ route('services.index') }}" class="hover:text-sky-700">Szolgáltatások</a>

                @auth
                    @if (auth()->user()->isPatient())
                        <a href="{{ route('appointments.create') }}" class="hover:text-sky-700">Időpontfoglalás</a>
                        <a href="{{ route('appointments.index') }}" class="hover:text-sky-700">Foglalásaim</a>
                        <a href="{{ route('profile.show') }}" class="hover:text-sky-700">Adataim</a>
                    @endif

                    @if (auth()->user()->isDoctor())
                        <a href="{{ route('doctor.dashboard') }}" class="hover:text-sky-700">Orvosi felület</a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-sky-700">Admin felület</a>
                    @endif
                @endauth
            </div>

            <div class="ml-auto flex items-center gap-3 text-sm">
                @auth
                    <span class="text-slate-500">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:text-sky-700">Kijelentkezés</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-sky-700">Bejelentkezés</a>
                    <a href="{{ route('register') }}" class="rounded bg-sky-700 px-3 py-1.5 text-white hover:bg-sky-800">Regisztráció</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1 w-full max-w-5xl mx-auto px-4 py-8">
        {{-- Visszajelző üzenet (pl. "A foglalást lemondtad.") --}}
        @if (session('status'))
            <div class="mb-6 rounded border border-sky-200 bg-sky-50 px-4 py-3 text-sky-800">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="max-w-5xl mx-auto px-4 py-4 text-sm text-slate-500">
            © {{ date('Y') }} Dentiva – fogászati időpontfoglaló
        </div>
    </footer>
</body>
</html>
