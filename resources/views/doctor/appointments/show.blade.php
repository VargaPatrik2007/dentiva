@extends('layouts.app')

@section('title', 'Foglalás részletei')

@section('content')
    @include('doctor.partials.nav')

    <h1 class="text-2xl font-semibold mb-6">Foglalás részletei</h1>

    <dl class="rounded border border-slate-200 bg-white p-6 grid gap-3 sm:grid-cols-[10rem_1fr]">
        <dt class="font-medium">Időpont</dt><dd>{{ $appointment->starts_at->translatedFormat('Y. F j., l H:i') }}</dd>
        <dt class="font-medium">Szolgáltatás</dt><dd>{{ $appointment->service->name }}</dd>
        <dt class="font-medium">Állapot</dt><dd>{{ $appointment->statusLabel() }}</dd>
        <dt class="font-medium">Páciens</dt><dd>{{ $appointment->patient->name }}</dd>
        <dt class="font-medium">Email</dt><dd>{{ $appointment->patient->email }}</dd>
        <dt class="font-medium">Telefon</dt><dd>{{ $appointment->patient->phone ?? '–' }}</dd>
        <dt class="font-medium">Megjegyzés</dt><dd>{{ $appointment->notes ?? '–' }}</dd>
    </dl>

    @if ($appointment->status === 'booked')
        <form method="POST" action="{{ route('doctor.completed-appointments.store', $appointment) }}" class="mt-6">
            @csrf
            <button type="submit" class="rounded bg-emerald-700 px-4 py-2 text-white hover:bg-emerald-800">Teljesítettnek jelölöm</button>
        </form>
    @endif
@endsection
