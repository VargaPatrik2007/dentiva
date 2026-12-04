@extends('layouts.app')

@section('title', 'Foglalás módosítása')

@section('content')
    <h1 class="text-2xl font-semibold mb-6">Foglalás módosítása</h1>

    <p class="mb-4 text-slate-600">
        Jelenlegi időpont: {{ $appointment->starts_at->translatedFormat('Y. F j., l H:i') }}
    </p>

    <x-todo>új időpont kiválasztása és mentése.</x-todo>
@endsection
