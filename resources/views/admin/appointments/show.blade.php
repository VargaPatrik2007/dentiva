@extends('layouts.app')

@section('title', 'Foglalás részletei')

@section('content')
    @include('admin.partials.nav')

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-semibold">Foglalás részletei</h1>
        <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-sky-700 underline">Módosítás</a>
    </div>

    <dl class="rounded border border-slate-200 bg-white p-6 grid gap-3 sm:grid-cols-[10rem_1fr]">
        <dt class="font-medium">Időpont</dt><dd>{{ $appointment->starts_at->translatedFormat('Y. F j., l H:i') }}</dd>
        <dt class="font-medium">Szolgáltatás</dt><dd>{{ $appointment->service->name }}</dd>
        <dt class="font-medium">Páciens</dt><dd>{{ $appointment->patient->name }}</dd>
        <dt class="font-medium">Orvos</dt><dd>{{ $appointment->doctor->name }}</dd>
        <dt class="font-medium">Állapot</dt><dd>{{ $appointment->statusLabel() }}</dd>
        <dt class="font-medium">Megjegyzés</dt><dd>{{ $appointment->notes ?? '–' }}</dd>
    </dl>
@endsection
